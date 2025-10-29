<!-- [ Main Content ] end -->
<footer class="dash-footer">
  <div class="footer-wrapper">
    <div class="py-1">
      <span class="text-muted"> <?php echo e(Utility::getValByName('footer_text') ? Utility::getValByName('footer_text') : ''); ?>

      </span>
    </div>

  </div>
</footer>

<!-- Warning Section Ends -->
<!-- Required Js -->
<script src="<?php echo e(asset('js/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/popper.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/perfect-scrollbar.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/feather.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/dash.js')); ?>"></script>
<script src="<?php echo e(asset('js/moment.min.js')); ?>"></script>

<script src="<?php echo e(asset('assets/js/plugins/bootstrap-switch-button.min.js')); ?>"></script>

<script src="<?php echo e(asset('assets/js/plugins/sweetalert2.all.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/simple-datatables.js')); ?>"></script>

<!-- Apex Chart -->
<script src="<?php echo e(asset('assets/js/plugins/apexcharts.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/main.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/choices.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/flatpickr.min.js')); ?>"></script>

<script src="<?php echo e(asset('js/jscolor.js')); ?>"></script>
<script src="<?php echo e(asset('js/custom.js')); ?>"></script>
<script src="<?php echo e(asset('js/select2.min.js')); ?>"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<?php if($message = Session::get('success')): ?>
  <script>
    show_toastr('success', '<?php echo $message; ?>');
  </script>
<?php endif; ?>
<?php if($message = Session::get('error')): ?>
  <script>
    // console.log("<?php echo $message; ?>")
    show_toastr('error', '<?php echo $message; ?>');
  </script>
<?php endif; ?>
<?php echo $__env->yieldPushContent('script-page'); ?>

<?php if(App\Models\Utility::getValByName1('gdpr_cookie') == 'on'): ?>
  <script type="text/javascript">
    var defaults = {
      'messageLocales': {
        /*'en': 'We use cookies to make sure you can have the best experience on our website. If you continue to use this site we assume that you will be happy with it.'*/
        'en': "<?php echo e(App\Models\Utility::getValByName1('cookie_text')); ?>"
      },
      'buttonLocales': {
        'en': 'Ok'
      },
      'cookieNoticePosition': 'bottom',
      'learnMoreLinkEnabled': false,
      'learnMoreLinkHref': '/cookie-banner-information.html',
      'learnMoreLinkText': {
        'it': 'Saperne di più',
        'en': 'Learn more',
        'de': 'Mehr erfahren',
        'fr': 'En savoir plus'
      },
      'buttonLocales': {
        'en': 'Ok'
      },
      'expiresIn': 30,
      'buttonBgColor': '#d35400',
      'buttonTextColor': '#fff',
      'noticeBgColor': '#000000',
      'noticeTextColor': '#fff',
      'linkColor': '#009fdd'
    };
  </script>
  <script src="<?php echo e(asset('js/cookie.notice.js')); ?>"></script>
<?php endif; ?>

<script>
  feather.replace();
  var pctoggle = document.querySelector("#pct-toggler");
  if (pctoggle) {
    pctoggle.addEventListener("click", function() {
      if (
        !document.querySelector(".pct-customizer").classList.contains("active")
      ) {
        document.querySelector(".pct-customizer").classList.add("active");
      } else {
        document.querySelector(".pct-customizer").classList.remove("active");
      }
    });
  }

  var themescolors = document.querySelectorAll(".themes-color > a");
  for (var h = 0; h < themescolors.length; h++) {
    var c = themescolors[h];

    c.addEventListener("click", function(event) {
      var targetElement = event.target;
      if (targetElement.tagName == "SPAN") {
        targetElement = targetElement.parentNode;
      }
      var temp = targetElement.getAttribute("data-value");
      removeClassByPrefix(document.querySelector("body"), "theme-");
      document.querySelector("body").classList.add(temp);
    });
  }
  //
  // var custthemebg = document.querySelector("#cust-theme-bg");
  // custthemebg.addEventListener("click", function () {
  //     if (custthemebg.checked) {
  //         document.querySelector(".dash-sidebar").classList.add("transprent-bg");
  //         document
  //             .querySelector(".dash-header:not(.dash-mob-header)")
  //             .classList.add("transprent-bg");
  //     } else {
  //         document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
  //         document
  //             .querySelector(".dash-header:not(.dash-mob-header)")
  //             .classList.remove("transprent-bg");
  //     }
  // });

  const myTable = document.querySelector(".datatable");
  const dataTable = new DataTable(myTable, {
    // Other configuration options go here...

    labels: {
      placeholder: "بحث...", // Search box placeholder
      search: "بحث:", // Search box label
      perPage: "عدد العناصر لكل صفحة", // Items per page label
      noRows: "لا توجد بيانات", // No data message
      info: "", // Table info text

      // Pagination labels
      first: "الاول",
      last: "الاخر",
      next: "التالى",
      prev: "السابق",
    },
  });



  function removeClassByPrefix(node, prefix) {
    for (let i = 0; i < node.classList.length; i++) {
      let value = node.classList[i];
      if (value.startsWith(prefix)) {
        node.classList.remove(value);
      }
    }
  }
</script>

<script>
  $(document).ready(function() {
    $('.select2-single').select2();
  });
</script>

<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase.js"></script>

<script>
  //   const firebaseConfig = {
  //     apiKey: "AIzaSyCr5-Sef3f-aY-YBO5b1o_kAktrdwLrZeY",
  //     authDomain: "hraccountingsystem.firebaseapp.com",
  //     projectId: "hraccountingsystem",
  //     storageBucket: "hraccountingsystem.appspot.com",
  //     messagingSenderId: "478366871905",
  //     appId: "1:478366871905:web:6dee83ce53bac5f12bd520",
  //     measurementId: "G-9Y6DFDNSNG"
  //   };

  const firebaseConfig = {
    apiKey: "AIzaSyCK0538esyvOg2DUq8avDOVyB21cETpsEM",
    authDomain: "accountingapp-c0d08.firebaseapp.com",
    projectId: "accountingapp-c0d08",
    storageBucket: "accountingapp-c0d08.appspot.com",
    messagingSenderId: "915038850064",
    appId: "1:915038850064:web:4657b0b58f4367c3474e95"
  };




  firebase.initializeApp(firebaseConfig);
  const messaging = firebase.messaging();

  messaging
    .requestPermission()
    .then(function() {
      return messaging.getToken()
    })
    .then(function(response) {
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
      $.ajax({
        url: "<?php echo e(url('store-token')); ?>",
        type: 'POST',
        data: {
          token: response
        },
        dataType: 'JSON',
        success: function(response) {
          console.log('Token updated');
        },
        error: function(error) {
          console.log(error);
          // alert(error);
        },
      });
    })
    .catch(function(error) {
      console.log(error);
      // alert(error);
    });

  messaging.onMessage(function(data) {
    console.log(data)
    // var badge = document.getElementById("messages");
    // badge.innerHTML = parseInt(badge.innerHTML) + 1;
  });
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/accounting/resources/views/partials/admin/footer.blade.php ENDPATH**/ ?>