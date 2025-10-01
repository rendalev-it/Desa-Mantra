<div id="qr" ></div>
<div id="data-gambar"></div>
<script src="{{ asset('js/qrcode.js') }}"></script>
<script type="text/javascript">
const qrDiv = document.getElementById('qr')
var qrCode = new QRCode(
    qrDiv,
    {
        text: 'www.google.de',
        width: 150,
        height: 150,
        onSuccess: (value) => {
            // console.log('value',value);
        }
    }
);
const src = qrDiv.children[0].toDataURL("image/png");
// document.getElementById('data-gambar').innerHTML  = src;
// console.info(src);
</script>