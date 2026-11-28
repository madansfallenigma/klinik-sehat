document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.clinic-alert.alert-success').forEach(function (alert) {
        window.setTimeout(function () {
            if (window.bootstrap && bootstrap.Alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }
        }, 5000);
    });
});
