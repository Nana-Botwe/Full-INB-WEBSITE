    </div><!-- /.content -->
    <footer style="padding:16px 26px;color:#829ab1;font-size:13px;border-top:1px solid var(--line);background:#fff">
      © <?= date('Y') ?> <?= e(setting('site_name', APP_NAME)) ?> — Website Admin.
    </footer>
  </div><!-- /.main -->
</div><!-- /.layout -->
<script>
  document.addEventListener('click', function(e){
    var sb = document.getElementById('sidebar');
    if(window.innerWidth <= 760 && sb.classList.contains('open')
       && !e.target.closest('#sidebar') && !e.target.closest('.menu-btn')){
      sb.classList.remove('open');
    }
  });
  document.querySelectorAll('form[data-confirm]').forEach(function(f){
    f.addEventListener('submit', function(e){ if(!confirm(f.dataset.confirm)) e.preventDefault(); });
  });
</script>
<script src="<?= BASE_URL ?>/assets/js/admin.js"></script>
</body>
</html>
