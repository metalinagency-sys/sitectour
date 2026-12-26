# python3 dong-goi.py 1.1.0  -> tăng số bản, đóng gói, ghi ban-moi.json vào thư mục kho
import sys,re,subprocess,zipfile,os,hashlib,json
v=sys.argv[1];K=sys.argv[2] if len(sys.argv)>2 else 'phat-hanh';P='sitec-trang-chu'
f=P+'/sitec-trang-chu.php';s=open(f).read();s=re.sub(r'(\* Version: ).*',r'\g<1>'+v,s);s=re.sub(r"(define\('STC_BAN',')[^']*",r'\g<1>'+v,s);open(f,'w').write(s)
f=P+'/readme.txt';s=open(f).read();open(f,'w').write(re.sub(r'(Stable tag: ).*',r'\g<1>'+v,s))
os.makedirs(K,exist_ok=True);z=f'{K}/{P}-{v}.zip'
with zipfile.ZipFile(z,'w',zipfile.ZIP_DEFLATED) as o:
    for d,_,fs in os.walk(P):
        for x in fs:
            f=os.path.join(d,x)
            # JS, CSS của mình được nén gọn khi đóng gói: khách mở nguồn chỉ thấy bản rút gọn, không còn ghi chú.
            if x.endswith(('.js','.css')) and not x.endswith('.min.js'):
                kq=subprocess.run(['npx','--yes','esbuild@0.28.2','--minify','--charset=utf8','--log-level=error','--loader='+x.rsplit('.',1)[1]],input=open(f,'rb').read(),capture_output=True,check=True).stdout
                assert len(kq)>500;o.writestr(f,kq)
            else:o.write(f)
h=hashlib.sha256(open(z,'rb').read()).hexdigest();json.dump({'version':v,'sha256':h,'tested':'7.2'},open(K+'/ban-moi.json','w'),indent=1);print(v,h[:12],os.path.getsize(z))
