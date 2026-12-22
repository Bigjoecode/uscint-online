@if (Session::has('success'))
    <div class="flash-alert-stack"
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        x-transition:enter="flash-alert-enter"
        x-transition:enter-start="flash-alert-enter-start"
        x-transition:enter-end="flash-alert-enter-end"
        x-transition:leave="flash-alert-leave"
        x-transition:leave-start="flash-alert-leave-start"
        x-transition:leave-end="flash-alert-leave-end">
        <div class="flash-alert flash-alert--success" role="alert" aria-live="polite">
            <div class="flash-alert__accent"></div>
            <div class="flash-alert__body">
                <div class="flash-alert__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M20 7L9.5 17.5L4 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="flash-alert__content">
                    <span class="flash-alert__eyebrow">Success</span>
                    <p class="flash-alert__message">{{ Session::get('success') }}</p>
                </div>

                <button type="button" class="flash-alert__close" @click="show = false" aria-label="Close notification">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="flash-alert__progress"></div>
        </div>
    </div>

    <style>
        .flash-alert-stack {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 2055;
            width: min(420px, calc(100vw - 32px));
        }

        .flash-alert {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(240, 253, 244, 0.98));
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.16);
            backdrop-filter: blur(10px);
        }

        .flash-alert--success .flash-alert__accent {
            position: absolute;
            inset: 0 auto 0 0;
            width: 6px;
            background: linear-gradient(180deg, #22c55e 0%, #15803d 100%);
        }

        .flash-alert__body {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 20px 18px 18px 22px;
        }

        .flash-alert__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #15803d;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65);
            flex-shrink: 0;
        }

        .flash-alert__icon svg,
        .flash-alert__close svg {
            width: 20px;
            height: 20px;
        }

        .flash-alert__content {
            flex: 1;
            min-width: 0;
            padding-top: 2px;
        }

        .flash-alert__eyebrow {
            display: inline-block;
            margin-bottom: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(34, 197, 94, 0.12);
            color: #166534;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .flash-alert__message {
            margin: 0;
            color: #1f2937;
            font-size: 15px;
            line-height: 1.55;
            font-weight: 500;
        }

        .flash-alert__close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.05);
            color: #475569;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
            flex-shrink: 0;
        }

        .flash-alert__close:hover {
            background: rgba(15, 23, 42, 0.1);
            color: #0f172a;
            transform: translateY(-1px);
        }

        .flash-alert__progress {
            height: 4px;
            background: linear-gradient(90deg, #22c55e 0%, #16a34a 60%, #15803d 100%);
            transform-origin: left center;
            animation: flashAlertCountdown 5s linear forwards;
        }

        @keyframes flashAlertCountdown {
            from {
                transform: scaleX(1);
            }

            to {
                transform: scaleX(0);
            }
        }

        .flash-alert-enter,
        .flash-alert-leave {
            transition: opacity 0.28s ease, transform 0.28s ease;
        }

        .flash-alert-enter-start,
        .flash-alert-leave-end {
            opacity: 0;
            transform: translate3d(28px, -8px, 0);
        }

        .flash-alert-enter-end,
        .flash-alert-leave-start {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (max-width: 576px) {
            .flash-alert-stack {
                top: 16px;
                right: 16px;
                left: 16px;
                width: auto;
            }

            .flash-alert__body {
                gap: 12px;
                padding: 16px 14px 14px 18px;
            }

            .flash-alert__icon {
                width: 40px;
                height: 40px;
                border-radius: 12px;
            }

            .flash-alert__message {
                font-size: 14px;
            }
        }
    </style>
@endif
