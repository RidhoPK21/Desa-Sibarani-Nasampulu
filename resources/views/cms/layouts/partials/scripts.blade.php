<script src="{{ asset('falcon/vendors/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/popper/popper.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/bootstrap/bootstrap.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/anchorjs/anchor.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/is/is.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/fontawesome/all.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/lodash/lodash.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/list.js/list.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/toastify-js/toastify.js') }}"></script>
<script src="{{ asset('falcon/js/theme.min.js') }}"></script>
<script>
    window.CMS = { assetUrl: @json(asset('falcon')) };
</script>
<script src="{{ asset('falcon/js/cms.js') }}?v={{ filemtime(public_path('falcon/js/cms.js')) }}"></script>
