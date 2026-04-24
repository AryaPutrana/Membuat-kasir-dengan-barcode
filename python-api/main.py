from fastapi import FastAPI
from Crypto.Cipher import AES
from Crypto.Util.Padding import pad, unpad
import base64, json

app = FastAPI()

KEY = b'1234567890123456'

def encrypt(data):
    cipher = AES.new(KEY, AES.MODE_CBC)
    ct = cipher.encrypt(pad(json.dumps(data).encode(), 16))
    return base64.b64encode(cipher.iv + ct).decode()

def decrypt(enc):
    raw = base64.b64decode(enc)
    iv = raw[:16]
    ct = raw[16:]
    cipher = AES.new(KEY, AES.MODE_CBC, iv)
    return json.loads(unpad(cipher.decrypt(ct), 16))

@app.post("/encrypt")
def enc(data: dict):
    return {"cipher": encrypt(data)}

@app.post("/decrypt")
def dec(payload: dict):
    return {"data": decrypt(payload["cipher"])}