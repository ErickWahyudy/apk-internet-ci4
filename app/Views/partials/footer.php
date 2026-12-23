<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                © <script>
                document.write(new Date().getFullYear())
                </script> <a href="wifi.kassandra.my.id" target="_blank">
                    KassandraWifi
                </a> All rights reserved.
            </div>

            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block"><?php echo '' . get_client_browser() . ''; ?>.
                    <?php echo '' . get_client_ip() . ''; ?></i> |
                    <?= $this->include('partials/app-version') ?>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.addEventListener("click", function(e) {
        const el =
            e.target.closest(".app-card") ||
            e.target.closest(".category-card") ||
            e.target.closest("a") ||
            e.target.closest("button");

        if (!el) return;

        let menuName = "";

        const spanEl = el.querySelector?.("span[data-key]");
        if (spanEl) {
            menuName = spanEl.getAttribute("data-key") || "";
        } else if (el.dataset && el.dataset.key) {
            menuName = el.dataset.key;
        } else if (el.classList.contains("app-card")) {
            menuName = el.dataset.url || "";
        } else if (el.classList.contains("category-card")) {
            menuName = el.getAttribute("data-category-name") || "";
        } else if (el.tagName === "A") {
            menuName = el.href;
        } else if (el.tagName === "BUTTON") {
            menuName = el.dataset.url || "";
        } else {
            menuName = (el.innerText || "").trim();
        }

        if (!menuName) return;

        fetch("/home/api/v1/last-menu", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                menu: menuName
            }),
            keepalive: true
        }).catch(() => {});
    });
});

function handleAjaxError(xhr) {
    if (xhr.status === 401) {
        let msg = "";
        try {
            let res = xhr.responseJSON || JSON.parse(xhr.responseText);
            msg = res.message || "Session expired! Harap login ulang.";
            Swal.fire({
                title: "Sesi Token Habis!",
                text: msg,
                icon: "warning"
            }).then(() => {
                window.location.href = "/login";
            });
        } catch {
            Swal.fire({
                title: "Sesi Token Habis!",
                text: "Session expired! Harap login ulang.",
                icon: "warning"
            }).then(() => {
                window.location.href = "/login";
            });
        }
        return true;
    }
    return false;
}
</script>

<?php
function get_client_ip()
{
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if (getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if (getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if (getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if (getenv('HTTP_FORWARDED'))
        $ipaddress = getenv('HTTP_FORWARDED');
    else if (getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'IP tidak dikenali';
    return $ipaddress;
}

function get_client_browser()
{
    $browser = '';
    if (strpos($_SERVER['HTTP_USER_AGENT'], 'Netscape'))
        $browser = 'Netscape';
    else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Firefox'))
        $browser = 'Firefox';
    else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome'))
        $browser = 'Chrome';
    else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Opera'))
        $browser = 'Opera';
    else if (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE'))
        $browser = 'Internet Explorer';
    else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Browser'))
        $browser = 'Browser';
    else
        $browser = 'Other';
    return $browser;
}

?>