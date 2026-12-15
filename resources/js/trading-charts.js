const ASSETS = {
    XAUUSD: {
        label: 'XAU/USD',
        name: 'Gold Spot',
        base: 3786.4,
        decimals: 2,
        step: 2.1,
        tpOffset: 11.4,
        slOffset: -6.2,
        change: '+2.48%',
        high: '3,798.90',
        low: '3,764.10',
        payoutAmount: '+$1,840.00',
        payoutBase: 1840,
        rail: 'USDT TRC20',
        seed: 17,
    },
    BTCUSD: {
        label: 'BTC/USD',
        name: 'Bitcoin',
        base: 96420.0,
        decimals: 2,
        step: 195.0,
        tpOffset: 960.0,
        slOffset: -510.0,
        change: '+3.14%',
        high: '97,540.00',
        low: '94,110.00',
        payoutAmount: '+$2,460.00',
        payoutBase: 2460,
        rail: 'Cash App',
        seed: 31,
    },
    EURUSD: {
        label: 'EUR/USD',
        name: 'Euro / Dollar',
        base: 1.1652,
        decimals: 4,
        step: 0.0011,
        tpOffset: 0.0044,
        slOffset: -0.0022,
        change: '+0.84%',
        high: '1.1694',
        low: '1.1588',
        payoutAmount: '+$940.00',
        payoutBase: 940,
        rail: 'Zelle',
        seed: 53,
    },
    NAS100: {
        label: 'NAS100',
        name: 'Nasdaq 100',
        base: 21480.5,
        decimals: 2,
        step: 38.0,
        tpOffset: 190.0,
        slOffset: -98.0,
        change: '+1.92%',
        high: '21,710.00',
        low: '21,210.00',
        payoutAmount: '+$2,610.00',
        payoutBase: 2610,
        rail: 'PayPal',
        seed: 71,
    },
    US30: {
        label: 'US30',
        name: 'Dow Jones',
        base: 44820.0,
        decimals: 2,
        step: 58.0,
        tpOffset: 245.0,
        slOffset: -135.0,
        change: '+1.36%',
        high: '45,120.00',
        low: '44,490.00',
        payoutAmount: '+$1,240.00',
        payoutBase: 1240,
        rail: 'Cash App',
        seed: 89,
    },
};

const TIMEFRAME_FACTORS = {
    '1M': 0.55,
    '5M': 0.8,
    '15M': 1.0,
    '1H': 1.35,
    '4H': 1.8,
};

function createSeededRandom(seed) {
    let state = seed >>> 0;

    return () => {
        state = (state * 1664525 + 1013904223) >>> 0;

        return state / 4294967296;
    };
}

function generateCandles(assetKey, timeframe, count) {
    const asset = ASSETS[assetKey] ?? ASSETS.XAUUSD;
    const tfScale = TIMEFRAME_FACTORS[timeframe] ?? 1.0;
    const tfOffset = timeframe.split('').reduce((acc, ch) => acc + ch.charCodeAt(0), 0);
    const rand = createSeededRandom(asset.seed * 131 + tfOffset);

    const step = asset.step * tfScale;
    const candles = [];
    let price = asset.base - step * 4.2;

    for (let i = 0; i < count; i++) {
        // Shape a realistic structure: early dip/consolidation followed by bullish surge toward TP.
        const trendBias = i < count * 0.35 ? -0.08 : i < count * 0.78 ? 0.34 : 0.16;
        const delta = (rand() - 0.48 + trendBias) * step;
        const open = price;
        const close = open + delta;
        const high = Math.max(open, close) + (0.2 + rand() * 0.7) * step;
        const low = Math.min(open, close) - (0.2 + rand() * 0.7) * step;
        const volume = 25 + rand() * 75 + (Math.abs(delta) / step) * 30;

        candles.push({ open, high, low, close, volume });
        price = close;
    }

    return candles;
}

function formatPrice(value, decimals) {
    return value.toLocaleString('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    });
}

function drawCandleChart(canvas, state) {
    const rect = canvas.getBoundingClientRect();

    if (rect.width < 20 || rect.height < 20) {
        return;
    }

    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const targetW = Math.round(rect.width * dpr);
    const targetH = Math.round(rect.height * dpr);

    if (canvas.width !== targetW || canvas.height !== targetH) {
        canvas.width = targetW;
        canvas.height = targetH;
    }

    const ctx = canvas.getContext('2d');
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const width = rect.width;
    const height = rect.height;
    const isCompact = state.variant === 'hero';
    const asset = ASSETS[state.asset] ?? ASSETS.XAUUSD;
    const candles = state.candles;

    const padLeft = isCompact ? 8 : 14;
    const padRight = isCompact ? 56 : 72;
    const padTop = isCompact ? 12 : 18;
    const padBottom = isCompact ? 16 : 26;
    const plotW = Math.max(40, width - padLeft - padRight);
    const plotH = Math.max(40, height - padTop - padBottom);

    ctx.clearRect(0, 0, width, height);

    const entryLevel = candles[Math.floor(candles.length * 0.52)]?.open ?? asset.base;
    const tpLevel = entryLevel + asset.tpOffset;
    const slLevel = entryLevel + asset.slOffset;

    let minPrice = Math.min(slLevel, ...candles.map((c) => c.low));
    let maxPrice = Math.max(tpLevel, ...candles.map((c) => c.high));
    const rangePad = (maxPrice - minPrice) * 0.12 || asset.step;
    minPrice -= rangePad;
    maxPrice += rangePad;

    const priceToY = (p) => padTop + ((maxPrice - p) / (maxPrice - minPrice)) * plotH;

    // Background grid
    const gridRows = isCompact ? 4 : 5;
    ctx.lineWidth = 1;
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.05)';
    ctx.font = `${isCompact ? 10 : 11}px ui-monospace, SFMono-Regular, Menlo, monospace`;
    ctx.fillStyle = 'rgba(148, 163, 184, 0.68)';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'middle';

    for (let r = 0; r <= gridRows; r++) {
        const y = Math.round(padTop + (plotH * r) / gridRows) + 0.5;
        ctx.beginPath();
        ctx.moveTo(padLeft, y);
        ctx.lineTo(padLeft + plotW, y);
        ctx.stroke();

        if (!isCompact || r % 2 === 0) {
            const labelVal = maxPrice - ((maxPrice - minPrice) * r) / gridRows;
            ctx.fillText(formatPrice(labelVal, asset.decimals), padLeft + plotW + 8, y);
        }
    }

    // Shaded TP / Payout profit zone
    const tpY = priceToY(tpLevel);
    const entryY = priceToY(entryLevel);
    const slY = priceToY(slLevel);

    ctx.fillStyle = 'rgba(46, 229, 181, 0.09)';
    ctx.fillRect(padLeft + plotW * 0.45, Math.min(tpY, entryY), plotW * 0.55, Math.abs(entryY - tpY));

    ctx.fillStyle = 'rgba(248, 113, 113, 0.08)';
    ctx.fillRect(padLeft + plotW * 0.45, Math.min(entryY, slY), plotW * 0.55, Math.abs(slY - entryY));

    // Level lines: TP, ENTRY, SL
    const levels = [
        { y: tpY, color: '#2ee5b5', label: `TP ${formatPrice(tpLevel, asset.decimals)}` },
        { y: entryY, color: 'rgba(226, 232, 240, 0.7)', label: `EN ${formatPrice(entryLevel, asset.decimals)}` },
        { y: slY, color: '#f87171', label: `SL ${formatPrice(slLevel, asset.decimals)}` },
    ];

    levels.forEach((lvl) => {
        if (lvl.y < padTop || lvl.y > padTop + plotH) {
            return;
        }

        ctx.save();
        ctx.setLineDash([4, 4]);
        ctx.strokeStyle = lvl.color;
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(padLeft + plotW * 0.42, lvl.y);
        ctx.lineTo(padLeft + plotW, lvl.y);
        ctx.stroke();
        ctx.restore();
    });

    // Subtle volume histogram at bottom
    const maxVol = Math.max(...candles.map((c) => c.volume), 1);
    const stepX = plotW / candles.length;
    const candleW = Math.max(3, Math.min(11, stepX * 0.62));

    candles.forEach((c, idx) => {
        const xCenter = padLeft + idx * stepX + stepX / 2;
        const volH = (c.volume / maxVol) * (plotH * 0.16);
        const bullish = c.close >= c.open;

        ctx.fillStyle = bullish ? 'rgba(46, 229, 181, 0.16)' : 'rgba(248, 113, 113, 0.14)';
        ctx.fillRect(xCenter - candleW / 2, padTop + plotH - volH, candleW, volH);
    });

    // Smooth EMA(9) trendline
    const emaValues = [];
    const k = 2 / (9 + 1);
    candles.forEach((c, idx) => {
        emaValues.push(idx === 0 ? c.close : c.close * k + emaValues[idx - 1] * (1 - k));
    });

    ctx.save();
    ctx.strokeStyle = 'rgba(56, 189, 248, 0.75)';
    ctx.lineWidth = isCompact ? 1.4 : 1.75;
    ctx.beginPath();
    emaValues.forEach((val, idx) => {
        const x = padLeft + idx * stepX + stepX / 2;
        const y = priceToY(val);

        if (idx === 0) {
            ctx.moveTo(x, y);
        } else {
            ctx.lineTo(x, y);
        }
    });
    ctx.stroke();
    ctx.restore();

    // Candlesticks
    candles.forEach((c, idx) => {
        const xCenter = padLeft + idx * stepX + stepX / 2;
        const openY = priceToY(c.open);
        const closeY = priceToY(c.close);
        const highY = priceToY(c.high);
        const lowY = priceToY(c.low);
        const bullish = c.close >= c.open;
        const color = bullish ? '#2ee5b5' : '#f87171';

        ctx.strokeStyle = color;
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        ctx.moveTo(xCenter, highY);
        ctx.lineTo(xCenter, lowY);
        ctx.stroke();

        const bodyTop = Math.min(openY, closeY);
        const bodyH = Math.max(2, Math.abs(closeY - openY));
        ctx.fillStyle = color;
        ctx.fillRect(xCenter - candleW / 2, bodyTop, candleW, bodyH);
    });

    // Live price tag on right axis
    const lastCandle = candles[candles.length - 1];
    const lastY = Math.max(padTop + 9, Math.min(padTop + plotH - 9, priceToY(lastCandle.close)));
    const isUp = lastCandle.close >= lastCandle.open;

    ctx.save();
    ctx.setLineDash([2, 3]);
    ctx.strokeStyle = isUp ? 'rgba(46, 229, 181, 0.55)' : 'rgba(248, 113, 113, 0.55)';
    ctx.beginPath();
    ctx.moveTo(padLeft, lastY);
    ctx.lineTo(padLeft + plotW, lastY);
    ctx.stroke();
    ctx.restore();

    const tagW = padRight - 6;
    const tagH = 18;
    const tagX = padLeft + plotW + 3;
    const tagY = lastY - tagH / 2;

    ctx.fillStyle = isUp ? '#2ee5b5' : '#f87171';
    ctx.beginPath();
    ctx.roundRect(tagX, tagY, tagW, tagH, 5);
    ctx.fill();

    ctx.fillStyle = '#041510';
    ctx.font = `700 ${isCompact ? 9.5 : 10.5}px ui-monospace, SFMono-Regular, Menlo, monospace`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(formatPrice(lastCandle.close, asset.decimals), tagX + tagW / 2, lastY + 0.5);

    // Interactive hover crosshair
    if (state.hoverIndex !== null && candles[state.hoverIndex]) {
        const idx = state.hoverIndex;
        const c = candles[idx];
        const x = padLeft + idx * stepX + stepX / 2;
        const y = priceToY(c.close);

        ctx.save();
        ctx.setLineDash([3, 3]);
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.25)';
        ctx.beginPath();
        ctx.moveTo(x, padTop);
        ctx.lineTo(x, padTop + plotH);
        ctx.moveTo(padLeft, y);
        ctx.lineTo(padLeft + plotW, y);
        ctx.stroke();
        ctx.restore();
    }
}

function mountTradingChart(root) {
    const canvas = root.querySelector('canvas[data-chart-canvas]');

    if (!canvas) {
        return;
    }

    const variant = root.dataset.chartVariant || 'full';
    const candleCount = variant === 'hero' ? 30 : 48;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const state = {
        variant,
        asset: root.dataset.defaultAsset || 'XAUUSD',
        timeframe: root.dataset.defaultTimeframe || '15M',
        candles: [],
        hoverIndex: null,
        isRunning: !reducedMotion.matches,
        isVisible: true,
        timerId: null,
    };

    const syncMetadata = () => {
        const asset = ASSETS[state.asset] ?? ASSETS.XAUUSD;
        const last = state.candles[state.candles.length - 1];
        const livePrice = last ? formatPrice(last.close, asset.decimals) : formatPrice(asset.base, asset.decimals);

        root.querySelectorAll('[data-chart-pair]').forEach((el) => {
            el.textContent = asset.label;
        });
        root.querySelectorAll('[data-chart-name]').forEach((el) => {
            el.textContent = asset.name;
        });
        root.querySelectorAll('[data-chart-price]').forEach((el) => {
            el.textContent = livePrice;
        });
        root.querySelectorAll('[data-chart-change]').forEach((el) => {
            el.textContent = asset.change;
        });
        root.querySelectorAll('[data-chart-high]').forEach((el) => {
            el.textContent = asset.high;
        });
        root.querySelectorAll('[data-chart-low]').forEach((el) => {
            el.textContent = asset.low;
        });
        root.querySelectorAll('[data-chart-payout]').forEach((el) => {
            el.textContent = asset.payoutAmount;
        });
        root.querySelectorAll('[data-chart-rail]').forEach((el) => {
            el.textContent = asset.rail;
        });

        const ohlcEl = root.querySelector('[data-chart-ohlc]');

        if (ohlcEl) {
            const candle = state.hoverIndex !== null ? state.candles[state.hoverIndex] : last;

            if (candle) {
                ohlcEl.textContent = `O ${formatPrice(candle.open, asset.decimals)}  H ${formatPrice(candle.high, asset.decimals)}  L ${formatPrice(candle.low, asset.decimals)}  C ${formatPrice(candle.close, asset.decimals)}`;
            }
        }
    };

    const render = () => {
        drawCandleChart(canvas, state);
        syncMetadata();
    };

    const rebuildSeries = () => {
        state.candles = generateCandles(state.asset, state.timeframe, candleCount);
        state.hoverIndex = null;
        render();
    };

    const tick = () => {
        if (!state.isRunning || !state.isVisible || document.hidden || state.candles.length === 0) {
            return;
        }

        const asset = ASSETS[state.asset] ?? ASSETS.XAUUSD;
        const tfScale = TIMEFRAME_FACTORS[state.timeframe] ?? 1.0;
        const last = state.candles[state.candles.length - 1];
        const nudge = (Math.random() - 0.47) * asset.step * tfScale * 0.42;
        const nextClose = last.close + nudge;

        last.close = nextClose;
        last.high = Math.max(last.high, nextClose);
        last.low = Math.min(last.low, nextClose);
        last.volume = Math.min(130, last.volume + Math.random() * 6);

        render();
    };

    const startLoop = () => {
        if (state.timerId !== null || !state.isRunning || !state.isVisible || document.hidden) {
            return;
        }

        state.timerId = window.setInterval(tick, variant === 'hero' ? 1400 : 1100);
    };

    const stopLoop = () => {
        if (state.timerId !== null) {
            window.clearInterval(state.timerId);
            state.timerId = null;
        }
    };

    // Asset switching
    root.querySelectorAll('[data-chart-asset]').forEach((btn) => {
        btn.addEventListener('click', () => {
            state.asset = btn.dataset.chartAsset;
            root.querySelectorAll('[data-chart-asset]').forEach((el) => {
                const active = el === btn;
                el.setAttribute('aria-pressed', String(active));
                el.toggleAttribute('data-active', active);
            });
            rebuildSeries();
        });
    });

    // Timeframe switching
    root.querySelectorAll('[data-chart-tf]').forEach((btn) => {
        btn.addEventListener('click', () => {
            state.timeframe = btn.dataset.chartTf;
            root.querySelectorAll('[data-chart-tf]').forEach((el) => {
                const active = el === btn;
                el.setAttribute('aria-pressed', String(active));
                el.toggleAttribute('data-active', active);
            });
            rebuildSeries();
        });
    });

    // Live feed pause/play control (WCAG 2.2.2)
    const toggleBtn = root.querySelector('[data-chart-live-toggle]');

    const updateToggleLabel = () => {
        if (!toggleBtn) {
            return;
        }

        toggleBtn.textContent = state.isRunning ? 'Pause live' : 'Resume live';
        toggleBtn.setAttribute('aria-label', state.isRunning ? 'Pause live price updates' : 'Resume live price updates');
    };

    if (toggleBtn) {
        updateToggleLabel();
        toggleBtn.addEventListener('click', () => {
            state.isRunning = !state.isRunning;
            updateToggleLabel();

            if (state.isRunning) {
                tick();
                startLoop();
            } else {
                stopLoop();
            }
        });
    }

    // Hover crosshair inspection
    if (variant !== 'hero') {
        canvas.addEventListener('pointermove', (event) => {
            const rect = canvas.getBoundingClientRect();
            const padLeft = 14;
            const padRight = 72;
            const plotW = Math.max(40, rect.width - padLeft - padRight);
            const relX = event.clientX - rect.left - padLeft;

            if (relX < 0 || relX > plotW) {
                state.hoverIndex = null;
            } else {
                const idx = Math.min(state.candles.length - 1, Math.max(0, Math.floor((relX / plotW) * state.candles.length)));
                state.hoverIndex = idx;
            }

            render();
        });

        canvas.addEventListener('pointerleave', () => {
            state.hoverIndex = null;
            render();
        });
    }

    // Pause when off-screen (contentvisibilityautostatechange + IntersectionObserver fallback)
    if ('contentVisibility' in document.documentElement.style) {
        root.addEventListener('contentvisibilityautostatechange', (event) => {
            state.isVisible = !event.skipped;

            if (state.isVisible) {
                render();
                startLoop();
            } else {
                stopLoop();
            }
        });
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    state.isVisible = entry.isIntersecting;

                    if (state.isVisible) {
                        render();
                        startLoop();
                    } else {
                        stopLoop();
                    }
                });
            },
            { rootMargin: '120px' },
        );

        observer.observe(root);
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopLoop();
        } else {
            render();
            startLoop();
        }
    });

    reducedMotion.addEventListener('change', (event) => {
        state.isRunning = !event.matches;
        updateToggleLabel();

        if (state.isRunning) {
            startLoop();
        } else {
            stopLoop();
        }
    });

    if ('ResizeObserver' in window) {
        const resizeObserver = new ResizeObserver(() => render());
        resizeObserver.observe(canvas);
    }

    rebuildSeries();
    startLoop();
}

function initTestimonyCarousels() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        const markersContainer = carousel.querySelector('[data-carousel-markers]');
        const statusEl = carousel.querySelector('[data-carousel-status]');

        if (!track) {
            return;
        }

        const slides = Array.from(track.children);

        if (slides.length === 0) {
            return;
        }

        let currentSlide = 0;
        let settledSlide = 0;
        let rafPending = false;
        let scrollDebounce = null;
        let hasInteracted = false;

        // Build accessible marker dots
        const markers = slides.map((slide, index) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'h-2 rounded-full transition-all focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]';
            btn.setAttribute('aria-label', slide.dataset.markerName || `Go to slide ${index + 1}`);
            btn.addEventListener('click', () => {
                hasInteracted = true;
                scrollToSlide(index);
            });
            markersContainer?.appendChild(btn);

            return btn;
        });

        const getSlideTargetLeft = (slide) => slide.offsetLeft - track.offsetLeft;

        const getMaxScrollLeft = () => Math.max(0, track.scrollWidth - track.clientWidth);

        const getMaxReachableIndex = () => {
            const maxLeft = getMaxScrollLeft();
            let maxIdx = 0;

            slides.forEach((slide, idx) => {
                if (getSlideTargetLeft(slide) <= maxLeft + 8) {
                    maxIdx = idx;
                }
            });

            return maxIdx;
        };

        const getNearestSlideIndex = () => {
            const scrollLeft = track.scrollLeft;
            let closestIdx = 0;
            let minDist = Number.POSITIVE_INFINITY;

            slides.forEach((slide, idx) => {
                const clampedLeft = Math.min(getSlideTargetLeft(slide), getMaxScrollLeft());
                const dist = Math.abs(clampedLeft - scrollLeft);

                if (dist < minDist) {
                    minDist = dist;
                    closestIdx = idx;
                }
            });

            return closestIdx;
        };

        const updateMarkers = (activeIdx) => {
            currentSlide = activeIdx;
            markers.forEach((btn, idx) => {
                const isCurrent = idx === activeIdx;
                btn.setAttribute('aria-current', isCurrent ? 'true' : 'false');
                btn.classList.toggle('w-7', isCurrent);
                btn.classList.toggle('bg-[#2ee5b5]', isCurrent);
                btn.classList.toggle('w-2', !isCurrent);
                btn.classList.toggle('bg-white/20', !isCurrent);
                btn.classList.toggle('hover:bg-white/40', !isCurrent);
            });
        };

        const scrollToSlide = (targetIdx, wrapByViewport = false) => {
            const maxIdx = getMaxReachableIndex();
            let resolved = targetIdx;

            if (wrapByViewport) {
                if (targetIdx > maxIdx) {
                    resolved = 0;
                } else if (targetIdx < 0) {
                    resolved = maxIdx;
                }
            } else {
                resolved = ((targetIdx % slides.length) + slides.length) % slides.length;
            }

            const slide = slides[resolved];
            const targetLeft = Math.min(getSlideTargetLeft(slide), getMaxScrollLeft());

            updateMarkers(resolved);
            track.scrollTo({
                left: targetLeft,
                behavior: prefersReducedMotion.matches ? 'auto' : 'smooth',
            });
        };

        const handleSettle = () => {
            const settled = getNearestSlideIndex();
            updateMarkers(settled);

            if (hasInteracted && settled !== settledSlide && statusEl) {
                statusEl.textContent = `Showing testimony ${settled + 1} of ${slides.length}`;
            }

            settledSlide = settled;
        };

        prevBtn?.addEventListener('click', () => {
            hasInteracted = true;
            scrollToSlide(currentSlide - 1, true);
        });

        nextBtn?.addEventListener('click', () => {
            hasInteracted = true;
            scrollToSlide(currentSlide + 1, true);
        });

        track.addEventListener(
            'scroll',
            () => {
                if (!rafPending) {
                    rafPending = true;
                    window.requestAnimationFrame(() => {
                        rafPending = false;
                        updateMarkers(getNearestSlideIndex());
                    });
                }

                if (!('onscrollend' in window)) {
                    window.clearTimeout(scrollDebounce);
                    scrollDebounce = window.setTimeout(handleSettle, 140);
                }
            },
            { passive: true },
        );

        if ('onscrollend' in window) {
            track.addEventListener('scrollend', handleSettle);
        }

        updateMarkers(0);
    });
}

function initTickers() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.querySelectorAll('[data-ticker-root]').forEach((root) => {
        const track = root.querySelector('[data-ticker-track]');
        const toggleBtn = root.querySelector('[data-ticker-toggle]');

        if (!track || !toggleBtn) {
            return;
        }

        let running = !prefersReducedMotion.matches;

        const sync = () => {
            track.dataset.running = String(running);
            toggleBtn.textContent = running ? 'Pause' : 'Play';
            toggleBtn.setAttribute('aria-label', running ? 'Pause live payout ticker' : 'Play live payout ticker');
        };

        toggleBtn.addEventListener('click', () => {
            running = !running;
            sync();
        });

        prefersReducedMotion.addEventListener('change', (event) => {
            running = !event.matches;
            sync();
        });

        sync();
    });
}

function initPayoutInteractiveWidgets() {
    // Bento card: "Check your network" interactive toggle
    document.querySelectorAll('[data-network-guard]').forEach((guard) => {
        const statusText = guard.querySelector('[data-guard-message]');
        const switchBtn = guard.querySelector('[data-guard-switch]');
        const keepBtn = guard.querySelector('[data-guard-keep]');

        if (!statusText || !switchBtn || !keepBtn) {
            return;
        }

        switchBtn.addEventListener('click', () => {
            guard.dataset.guardState = 'verified';
            statusText.innerHTML = 'Verified <strong class="text-[#2ee5b5]">USDT (TRC20)</strong> destination <code class="font-mono text-white">TJRy…tDeC</code>. Ready for instant payout.';
        });

        keepBtn.addEventListener('click', () => {
            guard.dataset.guardState = 'warning';
            statusText.innerHTML = 'This looks like an <strong class="text-white">ERC20 (0x…)</strong> address, but you selected <strong class="text-white">USDT (TRC20)</strong>.';
        });
    });

    // Live terminal payout rail estimator
    document.querySelectorAll('[data-rail-selector]').forEach((group) => {
        const etaEl = document.querySelector('[data-rail-eta]');
        const labelEl = document.querySelector('[data-rail-selected-label]');

        group.querySelectorAll('[data-rail-option]').forEach((btn) => {
            btn.addEventListener('click', () => {
                group.querySelectorAll('[data-rail-option]').forEach((other) => {
                    const active = other === btn;
                    other.setAttribute('aria-pressed', String(active));
                    other.toggleAttribute('data-active', active);
                });

                if (etaEl) {
                    etaEl.textContent = btn.dataset.railEta || '~9 min';
                }

                if (labelEl) {
                    labelEl.textContent = btn.dataset.railOption || 'USDT TRC20';
                }
            });
        });
    });
}

export function initTradingAndPayoutUI() {
    document.querySelectorAll('[data-live-chart]').forEach(mountTradingChart);
    initTestimonyCarousels();
    initTickers();
    initPayoutInteractiveWidgets();
}
