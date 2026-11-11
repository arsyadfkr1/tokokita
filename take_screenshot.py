import sys
import subprocess
import json
import urllib.request
import base64
import time
import asyncio
import websockets
import socket

def get_free_port():
    s = socket.socket()
    s.bind(('', 0))
    port = s.getsockname()[1]
    s.close()
    return port

async def capture(url, output_path, clip=None, eval_js=None):
    port = get_free_port()
    chrome = subprocess.Popen([
        r'C:\Program Files\Google\Chrome\Application\chrome.exe',
        '--headless', '--disable-gpu', '--window-size=1280,900', f'--remote-debugging-port={port}',
        url
    ])
    tabs = None
    for _ in range(40):
        time.sleep(0.2)
        try:
            tabs = json.loads(urllib.request.urlopen(f'http://127.0.0.1:{port}/json').read())
            if tabs:
                break
        except Exception:
            pass
    
    if not tabs:
        chrome.terminate()
        raise TimeoutError("Chrome did not start or open tab")

    try:
        target_tab = None
        for t in tabs:
            if '127.0.0.1' in t.get('url', ''):
                target_tab = t
                break
        if not target_tab:
            target_tab = tabs[0]
        
        ws_url = target_tab['webSocketDebuggerUrl']
        async with websockets.connect(ws_url, max_size=20*1024*1024) as ws:
            if eval_js:
                await ws.send(json.dumps({'id': 98, 'method': 'Runtime.evaluate', 'params': {'expression': eval_js}}))
                await ws.recv()
                await asyncio.sleep(0.5)

            params = {'format': 'png'}
            if clip:
                params['clip'] = clip
            await ws.send(json.dumps({'id': 100, 'method': 'Page.captureScreenshot', 'params': params}))
            while True:
                msg = json.loads(await ws.recv())
                if msg.get('id') == 100:
                    data = base64.b64decode(msg['result']['data'])
                    with open(output_path, 'wb') as f:
                        f.write(data)
                    print(f"Captured {output_path} ({len(data)} bytes)")
                    break
    finally:
        chrome.terminate()
        try:
            chrome.wait(timeout=2)
        except Exception:
            pass

if __name__ == '__main__':
    url = sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8000/katalog'
    out = sys.argv[2] if len(sys.argv) > 2 else r'screenshot\screenshot.png'
    js = sys.argv[3] if len(sys.argv) > 3 else None
    asyncio.run(capture(url, out, eval_js=js))
