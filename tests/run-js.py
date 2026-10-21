"""Run isolated JS consent tests with the macOS JavaScriptCore shell."""
from pathlib import Path
import subprocess
root=Path(__file__).resolve().parents[1]
subprocess.run(['/System/Library/Frameworks/JavaScriptCore.framework/Versions/A/Helpers/jsc','tests/consent.js'],cwd=root,check=True)

subprocess.run(['/System/Library/Frameworks/JavaScriptCore.framework/Versions/A/Helpers/jsc','tests/integrations.js'],cwd=root,check=True)

subprocess.run(['/System/Library/Frameworks/JavaScriptCore.framework/Versions/A/Helpers/jsc','tests/provider.js'],cwd=root,check=True)
