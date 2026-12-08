"""Hub hero background (hub-hero-vineet-window.webp) from Vineet's window portrait (1792x1024).
The photo is bright; the site hero is black. So: crop from the window frame rightwards (the person and the
corridor), grade it darker and cooler, darken the bright corridor and the top with a vignette, then place it
on the right of a 2400x1050 black canvas with a long fade on its left edge. Head stays in the right half.
Usage: python3 hub-hero-window.py <src.jpg> <out.png>   8 Dec 2026."""
import sys
import numpy as np
from PIL import Image, ImageEnhance
W, H = 2400, 1050
src = Image.open(sys.argv[1]).convert('RGB')
x0 = int(sys.argv[3]) if len(sys.argv) > 3 else 560          # crop start: keeps a ghost of the reflection
ph = src.crop((x0, 0, src.width, src.height))
s = H / ph.height
ph = ph.resize((round(ph.width * s), H), Image.LANCZOS)
ph = ImageEnhance.Color(ph).enhance(0.85)
ph = ImageEnhance.Contrast(ph).enhance(1.08)
a = np.asarray(ph).astype(np.float32) / 255
a = a ** 1.35                                                   # pull the bright greys down, keep the blacks
h, w = a.shape[:2]
yy, xx = np.mgrid[0:h, 0:w].astype(np.float32)
# Light falls on the face (about x 1150, y 230 in the source): keep it, darken away from it.
fx = (1150 - x0) * s; fy = 230 * s
d = np.sqrt(((xx - fx) / (w * 0.75)) ** 2 + ((yy - fy) / (h * 0.95)) ** 2)
a *= (1 - 0.55 * np.clip(d - 0.25, 0, 1) ** 1.2)[..., None]
# Right edge (bright corridor): extra fade.
a *= (1 - 0.45 * np.clip((xx - w * 0.82) / (w * 0.18), 0, 1))[..., None]
# Left edge: long fade into black.
fade = np.clip(xx / (w * 0.42), 0, 1) ** 1.6
a *= fade[..., None]
out = np.zeros((H, W, 3), np.float32)
out[:, W - w:] = a
Image.fromarray((out * 255).clip(0, 255).astype(np.uint8)).save(sys.argv[2])
print('photo x', W - w, '-', W, 'face x ~', round(W - w + fx))
