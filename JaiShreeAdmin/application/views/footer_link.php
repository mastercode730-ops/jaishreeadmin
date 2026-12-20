<script src="<?= base_url('assets/vendors/chart.js/Chart.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/misc.js'); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="jquery-3.6.0.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/off-canvas.js"></script>
<!-- Model Form library -->

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<!-- valiation library -->

<!-- data table library -->
<script src="<?= base_url('assets/js/custom.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/settings.js'); ?>"></script>
<script src="<?= base_url('assets/js/gleek.js'); ?>"></script>
<script src="<?= base_url('assets/js/styleSwitcher.js'); ?>"></script>
<script src="<?= base_url('assets/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/datatable-basic.min.js'); ?>"></script>

<!-- Global Smooth Click / Submit Loading Feedback -->
<div id="agni-top-loader"></div>
<div id="agni-page-spinner"><span class="agni-spin-dot"></span><span>Loading...</span></div>
<script>
(function() {
  var bar = document.getElementById('agni-top-loader');
  var spin = document.getElementById('agni-page-spinner');
  function showLoading() {
    if (bar) bar.classList.add('active');
    if (spin) spin.classList.add('active');
  }
  function hideLoading() {
    if (bar) bar.classList.remove('active');
    if (spin) spin.classList.remove('active');
  }
  window.addEventListener('pageshow', hideLoading);
  document.addEventListener('click', function(e) {
    var link = e.target.closest('a');
    if (!link) return;
    var href = link.getAttribute('href') || '';
    if (
      !href ||
      href.startsWith('#') ||
      href.startsWith('javascript:') ||
      link.hasAttribute('data-toggle') ||
      link.hasAttribute('data-bs-toggle') ||
      link.getAttribute('target') === '_blank' ||
      link.hasAttribute('download')
    ) return;
    showLoading();
  });
  document.addEventListener('submit', function(e) {
    if (e.target && e.target.tagName === 'FORM') {
      showLoading();
    }
  });
})();
</script>