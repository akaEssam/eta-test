<button id="sign" type="button">Sign</button>
<button id="sendToEta" style="display: none;" type="button">Send To Eta</button>
<div id="result"></div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">
  var signature;
  var socket = new WebSocket("ws://localhost:18088");

  $("#sign").click(function() {
    ConnectToSignatureServer();
  });


  $("#sendToEta").click(function() {
    $.ajax({
      type: "POST",
      url: "<?php echo e(route('sendTestInvoice')); ?>",
      data: {
        signature: signature
      },
      success: function(data) {
        $("#result").html('Document Sent To Eta');
      }
    });
  })

  function ConnectToSignatureServer() {

    socket.send('{Document:\'<?php echo $document->getSerialize(); ?>\',TokenCertificate:\'Egypt Trust Sealing CA\',Password:\'15775108\'}');


    socket.onmessage = function(response) {
      var responseObj = JSON.parse(response.data);

      if (responseObj.cades != 'NO_SOLTS_FOUND' && responseObj.cades != 'PASSWORD_INVAILD' && responseObj.cades !=
        'CERTIFICATE_NOT_FOUND' && responseObj.cades != 'NO_DEVICE_DETECTED') {
        $("#sendToEta").show();
        $("#result").html('Document Signed');
        signature = responseObj.cades;
      } else {
        $("#result").html(responseObj.cades);
      }
    };
  }

  socket.onclose = function() {
    $("#result").html('Connection is closed');
  };

  socket.onerror = function() {
    $("#result").html('Connection Error');
  };
  socket.onopen = function() {
    $("#result").html('Connection Open');
  };
</script>
<?php /**PATH C:\Users\Mohammed\Desktop\eta\resources\views/invoices.blade.php ENDPATH**/ ?>