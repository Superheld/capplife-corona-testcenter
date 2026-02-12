<button class="btn btn-secondary w-100 mb-5" data-bs-toggle="modal" data-bs-target="#qr">Scanner starten</button>

<div class="modal fade" id="qr" tabindex="-1" role="dialog" aria-labelledby="Scanner" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h3>Scanner</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <script src="https://unpkg.com/html5-qrcode@2.0.9/dist/html5-qrcode.min.js"></script>
                <div id="qr-reader" class="w-100 h-100"></div>
                <script>
                    function onScanSuccess(decodedText, decodedResult) {
                        // handle the scanned code as you like, for example:
                        console.log(`Code matched = ${decodedText}`, decodedResult);

                        // 1. Select the div element using the id property
                        const app = document.getElementById("qrResult");

                        app.innerText = decodedText;
                    }

                    var html5QrcodeScanner = new Html5QrcodeScanner(
                        "qr-reader", { fps: 10, qrbox: 250 }
                    );

                    html5QrcodeScanner.render(onScanSuccess);


                    function setCustomerCode ()
                    {
                        document.getElementById('customer_qr').value = document.getElementById('qrResult').innerText;

                        document.getElementById('customer_qr_grp').classList.add('is-filled');
                    }

                    function setProbenCode()
                    {
                        document.getElementById('proben_qr').value = document.getElementById('qrResult').innerText;

                        document.getElementById('proben_qr_grp').classList.add('is-filled');
                    }

                </script>
            </div>
            <div class="modal-footer">
                <small id="qrResult"></small><br />
                <div class="row w-100">
                    <div class="col-6">
                        <button class="btn btn-primary w-100" onclick="setCustomerCode()" data-bs-dismiss="modal" aria-label="Close">Kunde</button>
                    </div>
                    <div class="col-6">
                        <button class="btn btn-primary w-100" onclick="setProbenCode()" data-bs-dismiss="modal" aria-label="Close">Probe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

