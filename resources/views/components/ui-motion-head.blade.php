<script>
    window.siakadPageQueue = [];
    window.siakadPage = function (callback) { window.siakadPageQueue.push(callback); };
    document.documentElement.classList.add('ui-motion-doc', 'ui-booting');
    window.uiBootFallback = setTimeout(function () {
        document.documentElement.classList.remove('ui-booting');
    }, 1800);
</script>
