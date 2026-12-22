<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    tel: {
                        50: '#effafa', 100: '#d6f1f2', 200: '#b0e2e6', 300: '#7ccdd5', 400: '#45b0bc',
                        500: '#2a94a3', 600: '#217786', 700: '#1f6070', 800: '#1f4e5b', 900: '#1d424d',
                    },
                    yolk: {
                        50: '#fffbeb', 100: '#fef3c7', 300: '#fcd34d', 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706',
                    },
                },
            },
        },
    };
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>

<meta name="turbo-cache-control" content="no-cache">
<meta name="turbo-prefetch" content="false">
<style>.turbo-progress-bar{display:none!important}</style>
<script src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.12/dist/turbo.es2017-umd.js"></script>

<style>
    @media (max-width: 1023px) { input, select, textarea { font-size: 16px !important; } }
    button, a, label, select, summary { touch-action: manipulation; }
    html { -webkit-text-size-adjust: 100%; }
</style>
