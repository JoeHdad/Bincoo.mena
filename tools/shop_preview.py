"""Preview the cart/checkout design on the real shop, without changing the live site.

Serves http://localhost:8766: /shop/* is read from bincoo-mena.com with our design added,
everything else comes from this folder. Placing an order is blocked here.
"""
import re, urllib.request, urllib.error
from http.server import ThreadingHTTPServer, SimpleHTTPRequestHandler
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
LIVE, HERE = "https://bincoo-mena.com", "http://localhost:8766"
PARTS = ROOT / "wordpress" / "bincoo-shop"
TEXT = ("text/", "json", "javascript", "xml")


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a):
        return None


OPEN = urllib.request.build_opener(NoRedirect)


def part(name):
    return (PARTS / f"{name}.html").read_text(encoding="utf-8")


def design(html):
    """What wordpress/bincoo-shop.php does on the server."""
    m = re.search(r'<body[^>]*class="([^"]*)', html)
    if not m or not re.search(r"woocommerce-(cart|checkout)", m.group(1)):
        return html
    checkout = "woocommerce-checkout" in m.group(1) and "order-received" not in m.group(1)
    v = int((ROOT / "assets/css/shop.css").stat().st_mtime)
    head = (re.search(r'echo "(<script>.*?</script>)', (ROOT / "wordpress/bincoo-shop.php").read_text(encoding="utf-8")).group(1)
            + '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..600&family=Manrope:wght@400;500;600;700;800&display=swap">'
            + f'<link rel="stylesheet" href="/assets/css/shop.css?v={v}">')
    html = html.replace("</head>", head + "</head>", 1)
    html = html.replace(m.group(0), m.group(0) + " bm-shop", 1)
    html = re.sub(r'href="[^"]*"(>Continue shopping<)', r'href="/#collection"\1', html)
    html = re.sub(r'href="[^"]*"(>Return to shop<)', r'href="/#collection"\1', html)
    top = part("header") + (part("checkout-title") if checkout else "")
    html = re.sub(r'<header class="wp-block-template-part">.*?</header>', lambda _: top, html, count=1, flags=re.S)
    return re.sub(r'<footer class="wp-block-template-part">.*?</footer>', lambda _: part("footer"), html, count=1, flags=re.S)


class H(SimpleHTTPRequestHandler):
    def __init__(self, *a, **k):
        super().__init__(*a, directory=str(ROOT), **k)

    def log_message(self, *a):
        pass

    def reply(self, code, body, ctype, extra=()):
        self.send_response(code)
        self.send_header("Content-Type", ctype)
        self.send_header("Content-Length", str(len(body)))
        self.send_header("Cache-Control", "no-store")
        for k, v in extra:
            self.send_header(k, v)
        self.end_headers()
        if self.command != "HEAD":
            self.wfile.write(body)

    def proxy(self):
        body = self.rfile.read(int(self.headers.get("Content-Length") or 0)) or None
        where = urllib.request.unquote(self.path) + (body or b"").decode("utf-8", "replace")
        if self.command != "GET" and re.search(r"store/v1/checkout|wc-ajax=checkout", where):
            return self.reply(400, b'{"code":"preview","message":"Preview only: no order was placed.","data":{"status":400}}', "application/json")
        keep = ("cookie", "content-type", "accept", "nonce", "cart-token", "x-wp-nonce", "x-wc-store-api-nonce", "user-agent", "x-http-method-override")
        h = {k: v for k, v in self.headers.items() if k.lower() in keep}
        h.update({"Origin": LIVE, "Referer": LIVE + "/shop/"})
        req = urllib.request.Request(LIVE + self.path, data=body, headers=h, method=self.command)
        try:
            r = OPEN.open(req, timeout=40)
        except urllib.error.HTTPError as e:
            r = e
        data, ctype = r.read(), r.headers.get("Content-Type", "application/octet-stream")
        if any(t in ctype for t in TEXT):
            s = data.decode("utf-8", "replace")
            s = s.replace(LIVE, HERE).replace(LIVE.replace("/", "\\/"), HERE.replace("/", "\\/"))
            s = s.replace("https%3A%2F%2Fbincoo-mena.com", "http%3A%2F%2Flocalhost%3A8766")
            data = (design(s) if "text/html" in ctype else s).encode("utf-8")
        extra = [(k, r.headers[k].replace(LIVE, HERE)) for k in ("Location", "Nonce", "Cart-Token", "Cart-Hash", "User-ID", "X-WC-Store-API-Nonce", "X-WP-Nonce") if r.headers.get(k)]
        for c in r.headers.get_all("Set-Cookie") or []:
            extra.append(("Set-Cookie", re.sub(r";\s*(secure|domain=[^;]*)", "", c, flags=re.I)))
        self.reply(r.status, data, ctype, extra)

    def do_GET(self):
        self.proxy() if self.path.startswith("/shop") else super().do_GET()

    def do_POST(self):
        self.proxy()

    do_PUT = do_PATCH = do_DELETE = do_POST


if __name__ == "__main__":
    ThreadingHTTPServer(("127.0.0.1", 8766), H).serve_forever()
