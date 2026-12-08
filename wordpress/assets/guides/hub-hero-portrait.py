"""Hub hero background (hub-hero-vineet.webp): portrait cut out with rembg birefnet-portrait
(cut-birefnet-portrait.png), cropped above the desk, grayscale like the site avatars, on black with a soft grey
light, figure in the right half of a 2400x1050 canvas. 8 Dec 2026."""
import numpy as np
from PIL import Image, ImageOps, ImageEnhance, ImageFilter
W, H = 2400, 1050
cut = Image.open('cut-birefnet-portrait.png').convert('RGBA').crop((0, 0, 960, 1172))   # drop the desk and keyboard
s = 0.80
cut = cut.resize((round(cut.width * s), round(cut.height * s)), Image.LANCZOS)
rgb, a = cut.convert('RGB'), cut.getchannel('A')
g = ImageOps.grayscale(rgb)
g = ImageEnhance.Contrast(g).enhance(1.12)
g = ImageEnhance.Brightness(g).enhance(1.0)
# Fade the bottom 22% of the figure into black so the crop has no hard edge.
am = np.asarray(a).astype(np.float32)
h = am.shape[0]; f0 = int(h * 0.78)
ramp = np.ones(h, np.float32); ramp[f0:] = np.linspace(1, 0, h - f0) ** 1.4
am *= ramp[:, None]
a = Image.fromarray(am.clip(0, 255).astype(np.uint8))
# Background: black with a soft grey light behind the head (site palette: black, white, greys).
yy, xx = np.mgrid[0:H, 0:W].astype(np.float32)
cx, cy = 1840, 380
d = np.sqrt(((xx - cx) / 900) ** 2 + ((yy - cy) / 620) ** 2)
glow = np.clip(1 - d, 0, 1) ** 2.0 * 58
bg = Image.fromarray(np.dstack([glow] * 3).clip(0, 255).astype(np.uint8))
x = 1840 - cut.width // 2; y = H - cut.height
fig = Image.merge('RGB', [g, g, g])
bg.paste(fig, (x, y), a)
bg.save('hub-hero.png')
print('figure at x', x, '-', x + cut.width, 'y', y, '-', H, 'head top ~', y + round(130 * s))
