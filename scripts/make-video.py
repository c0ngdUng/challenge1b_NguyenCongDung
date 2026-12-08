"""Convert the recorded browser session into the exact MP4 filename requested."""
import json
import os
import shutil
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
OUT = Path(os.environ.get("DEMO_OUTPUT", str(ROOT / "artifacts")))
result = json.loads((OUT / "demo-result.json").read_text(encoding="utf-8"))
assert result["passed"]
ffmpeg = shutil.which("ffmpeg")
if ffmpeg is None:
    packages = Path(os.environ.get("LOCALAPPDATA", "")) / "Microsoft/WinGet/Packages"
    ffmpeg = str(next(packages.glob("Gyan.FFmpeg*/**/ffmpeg.exe")))
ffprobe = str(Path(ffmpeg).with_name("ffprobe.exe" if os.name == "nt" else "ffprobe"))
probe = subprocess.run([ffprobe, "-v", "error", "-show_entries", "format=duration", "-of", "json", result["video"]], capture_output=True, check=True, text=True)
duration = float(json.loads(probe.stdout)["format"]["duration"])


def timestamp(seconds):
    millis = max(0, int(seconds * 1000))
    return f"{millis // 3600000:02d}:{millis // 60000 % 60:02d}:{millis // 1000 % 60:02d},{millis % 1000:03d}"


subtitles = []
for index, chapter in enumerate(result["chapters"]):
    start = chapter["start_seconds"]
    end = result["chapters"][index + 1]["start_seconds"] if index + 1 < len(result["chapters"]) else duration
    subtitles.append(f"{index + 1}\n{timestamp(start)} --> {timestamp(min(end, duration))}\n{chapter['title']}\n")
(OUT / "demo-chapters.srt").write_text("\n".join(subtitles), encoding="utf-8")
output = OUT / "c0ngdUng_demochallenge1.mp4"
style = "FontName=Arial,FontSize=16,PrimaryColour=&H00FFFFFF,OutlineColour=&H00333333,BorderStyle=3,Outline=1,MarginV=15"
command = [ffmpeg, "-y", "-i", result["video"], "-vf", "subtitles=demo-chapters.srt:force_style='" + style + "'", "-c:v", "libx264", "-preset", "medium", "-crf", "25", "-pix_fmt", "yuv420p", "-r", "30", "-an", "-movflags", "+faststart", str(output)]
converted = subprocess.run(command, cwd=OUT, capture_output=True, text=True, encoding="utf-8", errors="replace")
if converted.returncode:
    raise RuntimeError(converted.stderr[-3000:])
probe = subprocess.run([ffprobe, "-v", "error", "-show_entries", "stream=codec_name,width,height,pix_fmt:format=duration,size", "-of", "json", str(output)], capture_output=True, check=True, text=True)
(OUT / "video-verification.json").write_text(probe.stdout, encoding="utf-8")
print("Created", output.name, "and verified media metadata.")
print(probe.stdout)
