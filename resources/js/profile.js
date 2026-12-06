const twoFactorData = document.getElementById('two-factor-data');

if (twoFactorData) {
    Promise.all([
        fetch(twoFactorData.dataset.qrUrl, { headers: { Accept: 'application/json' } }).then((response) => response.json()),
        fetch(twoFactorData.dataset.secretUrl, { headers: { Accept: 'application/json' } }).then((response) => response.json()),
    ]).then(([qr, secret]) => {
        document.getElementById('two-factor-qr').innerHTML = qr.svg;
        document.getElementById('two-factor-secret').textContent = secret.secretKey;
    });
}
