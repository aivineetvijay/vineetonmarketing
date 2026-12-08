"""Fits a wide banner into the guide hero background (2400x1050, left half kept clear for the headline).
Scales the artwork, pins it bottom-right, and extends its own edge colours left and up (blurred) to fill
the canvas, with a feathered seam. Usage: python3 extend-hero-background.py <in> <scale> <feather> <out.png>
Used 8 Dec 2026 for hero-claude-code-website: scale 0.94, feather 160."""
import sys
import numpy as np
from PIL import Image, ImageFilter, ImageDraw, ImageChops
src = Image.open(sys.argv[1]).convert('RGB')
W, H = 2400, 1050
s = float(sys.argv[2]); F = int(sys.argv[3])
fw, fh = round(src.width * s), round(src.height * s)
fg = src.resize((fw, fh), Image.LANCZOS)
fx, fy = W - fw, H - fh
a = np.asarray(fg).astype(np.float32)
# Edge-extend: every pixel outside the artwork takes the colour of the nearest artwork edge pixel.
ys = np.clip(np.arange(H) - fy, 0, fh - 1)
xs = np.clip(np.arange(W) - fx, 0, fw - 1)
# Average a 12px-deep strip at each edge so single-pixel noise doesn't streak.
top = a[:12].mean(axis=0)          # fw x 3
left = a[:, :12].mean(axis=1)      # fh x 3
bg = np.zeros((H, W, 3), np.float32)
bg[:] = a[ys][:, xs]
bg[:fy, fx:] = top[None, :, :]
bg[fy:, :fx] = left[:, None, :]
bg[:fy, :fx] = a[:12, :12].mean(axis=(0, 1))
img = Image.fromarray(bg.clip(0, 255).astype(np.uint8)).filter(ImageFilter.GaussianBlur(45))
mask = Image.new('L', (fw, fh), 255)
m1 = Image.new('L', (fw, fh), 255); d = ImageDraw.Draw(m1)
m2 = Image.new('L', (fw, fh), 255); e = ImageDraw.Draw(m2)
for i in range(F):
    v = int(255 * (i / F) ** 1.5)
    d.line([(i, 0), (i, fh)], fill=v); e.line([(0, i), (fw, i)], fill=v)
mask = ImageChops.multiply(m1, m2)
img.paste(fg, (fx, fy), mask)
img.save(sys.argv[4])
print('art', fx, fy, fw, fh, 'laptop left', fx + round(570 * s), 'person left', fx + round(1210 * s))
