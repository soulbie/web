<?php
/**
 * Footer dùng chung cho Admin - Đóng các thẻ HTML mở từ header.php
 */
?>
    </div><!-- end .page-body -->
</div><!-- end .main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Đồng hồ realtime trên topbar
function updateClock() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
    const el = document.getElementById('topbar-clock');
    if (el) el.textContent = now.toLocaleDateString('vi-VN', options);
}
updateClock();
setInterval(updateClock, 1000);
</script>
</body>
</html>
