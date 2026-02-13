
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Scanner QR Code</title>
  <script src="../script/codeQr-min.js"></script>
<style>
    body{overflow: hidden; position: absolute ; top: 10%; left: 40%; background-color: rgba(0, 0, 0, 0.4); text-align: center;align-items: center; font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;}
    #reader{border-radius: 10px;box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3), 0px 0px 20px rgba(0, 0, 0, 0.2), 0px -3px 10px rgba(0, 0, 0, 0.1);}
    h1{color: red;font-weight: bold; font-size: 50px; }

</style>
</head>
<body>
    <h1>My event</h1>
  <h2>Scanner votre QR Code</h2>
  <div id="reader" style="width: 300px;"></div>
  <p id="result">Résultat...</p>
  <div class="container"></div>

  <script>
  function handleScanSuccess(decodedText, decodedResult) {
    console.log("QR détecté:", decodedText);

    // Requête vers le script PHP
    fetch("verifyQr.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "qrText=" + encodeURIComponent(decodedText)
    })
    .then(response => response.text())
    .then(result => {
      document.getElementById("result").innerText = result;
    });
  }

  const html5QrCode = new Html5Qrcode("reader");

  Html5Qrcode.getCameras().then(devices => {
    if (devices && devices.length) {
      html5QrCode.start(
        { facingMode: "environment" }, // caméra arrière (si dispo)
        { fps: 10, qrbox: 250 },
        handleScanSuccess
      );
    }
  }).catch(err => {
    console.error("Erreur caméra:", err);
    document.getElementById("result").innerText = "Erreur d'accès caméra";
  });


</script>

</body>
</html>
