    </div><!-- /content-area -->
</div><!-- /main -->

<div id="sidebar-overlay" onclick="document.getElementById('sidebar').classList.remove('show');this.style.display='none'"
     style="display:none;position:fixed;inset:0;background:rgba(13,13,20,0.4);z-index:199;backdrop-filter:blur(2px);"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function() {
    if ($('.dt-table').length) {
        $('.dt-table').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                emptyTable: "Belum ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: { previous: "&lsaquo;", next: "&rsaquo;" }
            },
            pageLength: 10
        });
    }
});

document.querySelector('.sidebar-toggle')?.addEventListener('click', function() {
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('show');
    overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
});

var flashAlert = document.querySelector('.alert.fade');
if (flashAlert) {
    setTimeout(function() {
        flashAlert.classList.remove('show');
        setTimeout(function() { flashAlert.remove(); }, 300);
    }, 5000);
}
</script>
</body>
</html>
