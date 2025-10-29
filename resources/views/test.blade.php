<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Document</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ua-parser-js/0.7.28/ua-parser.min.js"></script>
    <script>
      const parser = new UAParser();
      const result = parser.getResult();
      const deviceName = result.os.name + ' ' + result.device.model;
      alert(deviceName);
    </script>
  </head>
  <body>
  </body>
</html>