 <!-- build:js assets/vendor/js/core.js -->
 <script src="{{ asset('assets/vendor/libs/swiper/swiper-bundle.min.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/jquery/jquery.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/popper/popper.js') }}"></script>
 <script src="{{ asset('/assets/vendor/js/bootstrap.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/hammer/hammer.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/i18n/i18n.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
 <script src="{{ asset('/assets/vendor/js/menu.js') }}"></script>
 <script src="{{ asset('assets/vendor/js/jquery.maskMoney.js') }}"></script>

 <!-- endbuild -->

 <!-- Vendors JS -->
 <!-- Vendors JS -->
 <script src="{{ asset('assets/vendor/libs/moment/moment.js') }}"></script>
 <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
 <script src="{{ asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
 <script src="{{ asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js') }}"></script>
 <script src="{{ asset('assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
 <script src="{{ asset('assets/vendor/libs/pickr/pickr.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
 <script src="{{ asset('/assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>
 <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
 <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
     integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous"
     referrerpolicy="no-referrer"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.1/feather.min.js"
     integrity="sha512-4lykFR6C2W55I60sYddEGjieC2fU79R7GUtaqr3DzmNbo0vSaO1MfUjMoTFYYuedjfEix6uV9jVTtRCSBU/Xiw==" crossorigin="anonymous"
     referrerpolicy="no-referrer"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8/dist/polyfill.js"></script>
 <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
 <script src="{{ asset('assets/js/jquery.mask.min.js') }}"></script>
 <script src="https://cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script>
 {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.25.0/ckeditor.js"></script>
 <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script> --}}
 <link href="https://cdn.jsdelivr.net/npm/summernote/dist/summernote.min.css" rel="stylesheet">
 <script src="https://cdn.jsdelivr.net/npm/summernote/dist/summernote.min.js"></script>

 <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
 <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

 <script>
     var swiper1 = new Swiper(".cardswiper", {
         slidesPerView: "auto",
         spaceBetween: 0,
         pagination: false
     });

     /* swiper carousel connectionwiper */
     var swiper2 = new Swiper(".connectionwiper", {
         slidesPerView: "auto",
         spaceBetween: 0,
         pagination: false
     });
 </script>

 <script>
     $(function() {
         $(".flatpickr-date").flatpickr();

     });
 </script>
 <!-- Main JS -->
 @if ($message = Session::get('success'))
     <script>
         toastr.options.showEasing = 'swing';
         toastr.options.hideEasing = 'linear';
         toastr.options.progressBar = true;
         toastr.success("{{ $message }}", "Berhasil", {
             timeOut: 3000
         });
     </script>
 @endif

 @if ($message = Session::get('error'))
     <script>
         toastr.options.showEasing = 'swing';
         toastr.options.hideEasing = 'linear';
         toastr.options.progressBar = true;
         toastr.error("{{ $message }}", "Gagal", {
             timeOut: 4000
         });
         Swal.fire({
             icon: 'error',
             title: 'Gagal Menyimpan Data',
             text: "{{ $message }}",
             confirmButtonText: 'Tutup',
             buttonsStyling: false,
             customClass: {
                 popup: 'v2-delete-modal rounded-xl p-5',
                 confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer'
             }
         });
     </script>
 @endif

 @if ($message = Session::get('warning'))
     <script>
         toastr.options.showEasing = 'swing';
         toastr.options.hideEasing = 'linear';
         toastr.options.progressBar = true;
         toastr.warning("{{ $message }}", "Perhatian", {
             timeOut: 3000
         });
     </script>
 @endif

 @if ($errors->any())
     @php
         $err = implode('<br>', $errors->all());
     @endphp
     <script>
         Swal.fire({
             icon: 'error',
             title: 'Gagal Menyimpan Data',
             html: `<div class="text-center text-xs sm:text-sm text-slate-700 mt-2">{!! $err !!}</div>`,
             confirmButtonText: 'Tutup',
             buttonsStyling: false,
             customClass: {
                 popup: 'v2-delete-modal rounded-xl p-5',
                 confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer'
             }
         });
     </script>
 @endif
 <script>
     $(document).on('click', '.delete-confirm', function(event) {
         var form = $(this).closest("form");
         var name = $(this).data("name") || '';
         event.preventDefault();
         if (typeof window.showDeleteConfirm === 'function') {
             window.showDeleteConfirm({
                 title: 'Hapus Data Ini?',
                 message: 'Apakah Anda yakin ingin menghapus data berikut?',
                 itemName: name,
                 warningNote: 'Data yang telah dihapus tidak dapat dipulihkan kembali.',
                 confirmText: 'Ya, Hapus',
                 onConfirm: () => form.submit()
             });
         }
     });

     $('.cancel-confirm').click(function(event) {
         var form = $(this).closest("form");
         var name = $(this).data("name") || '';
         event.preventDefault();
         if (typeof window.showDeleteConfirm === 'function') {
             window.showDeleteConfirm({
                 title: 'Batalkan Data Ini?',
                 message: 'Apakah Anda yakin ingin membatalkan data berikut?',
                 itemName: name,
                 warningNote: 'Tindakan pembatalan akan langsung diproses.',
                 confirmText: 'Ya, Batalkan',
                 onConfirm: () => form.submit()
             });
         }
     });
     //  $('.delete-confirm').click(function(event) {
     //      var form = $(this).closest("form");
     //      var name = $(this).data("name");
     //      event.preventDefault();
     //      Swal.fire({
     //          title: `Apakah Anda Yakin Ingin Menghapus Data Ini ?`,
     //          text: "Jika dihapus maka data akan hilang permanent.",
     //          icon: "warning",
     //          buttons: true,
     //          dangerMode: true,
     //          showCancelButton: true,
     //          confirmButtonColor: "#554bbb",
     //          cancelButtonColor: "#d33",
     //          confirmButtonText: "Yes, Hapus Saja!"
     //      }).then((result) => {
     //          /* Read more about isConfirmed, isDenied below */
     //          if (result.isConfirmed) {
     //              form.submit();
     //          }
     //      });
     //  });
    //  function toggleZoomScreen() {
    //      var width = window.screen.width;

    //      if (width <= 1366 && width >= 1024 && width != 800) {
    //          document.body.style.zoom = "75%";
    //      }
    //  }
    //  toggleZoomScreen();
 </script>


 <script src="{{ asset('/assets/js/main.js') }}"></script>



 @stack('myscript')
