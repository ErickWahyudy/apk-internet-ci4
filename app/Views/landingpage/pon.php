<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PON Calculator - Kassandra WiFi</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <!-- Bootstrap 4 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Custom Style -->
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Source Sans Pro', sans-serif;
    }

    .container {
      max-width: 600px;
      margin-top: 50px;
    }

    .card {
      border: none;
      border-radius: 8px;
      box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    }

    .card-header {
      background-color: #007bff;
      color: white;
      font-weight: bold;
    }

    .btn-primary {
      width: 100%;
      padding: 10px;
    }

    .form-group label {
      font-weight: 500;
    }
  </style>
</head>

<body>

  <!-- Main content -->
  <div class="container">
    <div class="card">
      <div class="card-header">
        PON Calculator
      </div>
      <div class="card-body">
        <div class="form-group">
          <label for="inputLaser">Input Laser (dBm)</label>
          <input type="number" class="form-control" id="inputLaser" placeholder="Masukkan Input Laser"
            required autocomplete="off">
        </div>
        <div class="form-group">
          <label for="splitterRatio">Splitter Ratio</label>
          <select class="form-control" id="splitterRatio">
            <option value="0_0">Tanpa Ratio</option>
            <option value="22_0.25">01:99</option>
            <option value="19_0.3">02:98</option>
            <option value="17.6_0.35">03:97</option>
            <option value="16.2_0.38">04:96</option>
            <option value="14.8_0.42">05:95</option>
            <option value="14.14_0.86">06:94</option>
            <option value="13.48_0.92">07:93</option>
            <option value="12.82_0.98">08:92</option>
            <option value="12.16_1.04">09:91</option>
            <option value="11.5_1.1">10:90</option>
            <option value="9.75_1.35">15:85</option>
            <option value="8_1.17">20:80</option>
            <option value="7_1.95">25:75</option>
            <option value="6.4_2.3">30:70</option>
            <option value="5.35_2.7">35:65</option>
            <option value="4.7_3.1">40:60</option>
            <option value="4.05_3.3">45:55</option>
            <option value="3.4_3.4">50:50</option>
          </select>
        </div>
        <div class="form-group">
          <label for="splitterPlc">Splitter PLC</label>
          <select class="form-control" id="splitterPlc">
            <option value="0">Tanpa Splitter</option>
            <option value="0.28">1:2</option>
            <option value="5.8">1:4</option>
            <option value="8.8">1:8</option>
            <option value="10.7">1:16</option>
            <option value="15.04">1:32</option>
            <option value="18.07">1:64</option>
          </select>
        </div>
        <div class="form-group">
          <label for="outputLaser">Output Laser (dBm)</label>
          <input type="text" class="form-control" id="outputLaser" readonly>
        </div>
        <div class="form-group">
          <label for="nextOdp">Next ODP (dBm)</label>
          <input type="text" class="form-control" id="nextOdp" readonly>
        </div>
        <button class="btn btn-primary" id="hitung" onClick="hitung();">Hitung</button>
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

  <script>
    function hitung() {
      var input = parseFloat($('#inputLaser').val());
      if (isNaN(input)) {
        alert('Masukkan nilai Input Laser yang valid');
        return;
      }

      var ratio = $('#splitterRatio').val();
      var plc = parseFloat($('#splitterPlc').val());

      var sRatio = ratio.split('_');
      var lossRatioPlc = parseFloat(sRatio[0]);
      var lossRatio = parseFloat(sRatio[1]);

      var hitung = input - (lossRatioPlc + plc);
      var hasil = hitung.toFixed(2);
      var nextOdp = input - lossRatio;

      $('#outputLaser').val(hasil);
      $('#nextOdp').val(nextOdp.toFixed(2));
    }
  </script>

</body>

</html>