import pathlib
import re

root = pathlib.Path(r"c:\xampp\htdocs\CIT")
lockup = """<span class="logo__lockup">
        <span class="logo__badge" aria-hidden="true"><img class="logo__emblem" src="assets/img/brand/logo-mark.png" alt="" width="512" height="512" /></span>
        <span class="logo__words">
          <span class="logo__name">Cranium<span class="logo__it">IT</span></span>
          <span class="logo__tag">Edifies Technology</span>
        </span>
      </span>"""
pat = re.compile(
    r'<img class="logo__img" src="assets/img/brand/logo-landscape-white\.png" alt="CraniumIT (?:&mdash;|\u2014) Edifies Technology" width="1550" height="512" />'
)
files = list(root.glob("*.html")) + list((root / "partials").glob("*.html"))
for path in files:
    raw = path.read_bytes()
    newline = "\r\n" if b"\r\n" in raw else "\n"
    text = raw.decode("utf-8")
    updated, count = pat.subn(lockup.replace("\n", newline), text)
    updated = updated.replace("css/styles.css?v=11", "css/styles.css?v=12")
    if updated != text:
        path.write_bytes(updated.encode("utf-8"))
        print(f"{path.name}: logos={count}")
    else:
        print(f"{path.name}: unchanged")
