import json
a=json.load(open("build/assets.json")); iso=a["iso"]; F=a["fonts"]
t=open("template.html").read()
t=t.replace("gsap&&gsap.set('#ld-ring',{opacity:1})","window.gsap&&gsap.set('#ld-ring',{opacity:1})")
P=lambda ds:"".join(f'<path d="{d}"/>' for d in ds)
VB='viewBox="190 73 461 449"'
static_parts=[iso["ring"]]+iso["horizon"]+iso["waves"]+iso["dots"]+iso["arcs"]+iso["rays"]
loader=(f'<svg id="ld-seal" {VB} role="img" aria-label="Inversa">'
 f'<circle id="ld-track" cx="420.5" cy="297.5" r="219" fill="none" stroke="currentColor" stroke-width="9" opacity=".18"/>'
 f'<circle id="ld-progress" cx="420.5" cy="297.5" r="219" fill="none" stroke="currentColor" stroke-width="9" pathLength="1" stroke-dasharray="1" stroke-dashoffset="0" transform="rotate(-90 420.5 297.5)"/>'
 f'<path id="ld-ring" d="{iso["ring"]}" opacity="0"/>'
 f'<g id="ld-arcs">{P(iso["arcs"])}</g><g id="ld-rays">{P(iso["rays"])}</g>'
 f'<g id="ld-horizon">{P(iso["horizon"])}</g><g id="ld-waves">{P(iso["waves"])}</g><g id="ld-dots">{P(iso["dots"])}</g>'
 f'<path id="ld-fig" data-fig d="{iso["figs"]["logo"]}"/><path data-flow d="{iso["outer"]["4"]}" opacity="0"/></svg>')
def seal(idattr="",rest="logo",style="width:46px;height:46px;color:var(--arena)"):
    rays="".join(f'<path class="ray" d="{d}"/>' for d in iso["rays"])
    waves="".join(f'<path class="wave" d="{d}"/>' for d in iso["waves"])
    body=P([iso["ring"]]+iso["horizon"]+iso["dots"]+iso["arcs"])
    return (f'<svg {idattr} class="seal" data-rest="{rest}" {VB} aria-hidden="true" style="{style};overflow:visible"><g fill="currentColor">{body}{rays}{waves}'
            f'<path data-fig d="{iso["figs"][rest]}"/><path data-flow d="{iso["outer"][rest]}"/></g></svg>')
def vb(bb,pad=0): x0,y0,x1,y1=bb; return f'{x0-pad:.1f} {y0-pad:.1f} {x1-x0+2*pad:.1f} {y1-y0+2*pad:.1f}'
lt=a["logotipo"]
wordmark=f'<svg class="wordmark" viewBox="{vb(lt["bb"],4)}" aria-hidden="true"><g fill="currentColor">{P(lt["d"])}</g></svg>'
def fig(n,cls="",style=""):
    o=a["recurso figura "+str(n)]
    return f'<svg class="{cls}" viewBox="{vb(o["bb"],6)}" aria-hidden="true" style="{style}"><g fill="currentColor">{P(o["d"])}</g></svg>'
def sep(n,bg,col):
    o=a["renglon "+str(n)]; x0,y0,x1,y1=o["bb"]
    return f'<div class="sep-wrap" style="background:{bg}"><svg class="sep" viewBox="{x0:.1f} {y0-10:.1f} {x1-x0:.1f} {y1-y0+20:.1f}" preserveAspectRatio="none" aria-hidden="true" style="height:clamp(30px,4.2vw,58px);color:{col}">{P(o["d"])}</svg></div>'
o=a["renglon 2"]; x0,y0,x1,y1=o["bb"]
wline=f'<svg class="wline" viewBox="{x0:.1f} {y0:.1f} {x1-x0:.1f} {y1-y0:.1f}" preserveAspectRatio="none" aria-hidden="true" style="overflow:visible"><g fill="currentColor">{P(o["d"])}</g></svg>'
c="color:var(--arena)"
R={"__F_GELOURA__":F["geloura"],"__F_JL__":F["juturuLight"],"__F_JR__":F["juturuRegular"],"__F_JM__":F["juturuMedium"],
"__LOADER_SVG__":loader,"__HEADER_SEAL__":seal('id="hd-seal"'),"__HEADER_SEAL2__":seal(),"__WORDMARK__":wordmark,
"__SEP_ARENA__":sep(1,"var(--arena)","var(--rosa)"),"__SEP_CAQUI__":sep(3,"var(--arena)","var(--oliva)"),
"__SEP_ARENA2__":sep(2,"var(--arena)","var(--caqui)"),"__SEP_CAQUI2__":sep(1,"var(--arena)","var(--bordo)"),
"__WLINE__":wline,**{f"__SEAL_{k}__":seal("",k,"width:100%;height:100%") for k in ["4","logo","2","3"]},
"__FLOOR__":(lambda o:f'<svg class="floor" viewBox="{o["bb"][0]:.1f} {o["bb"][1]-6:.1f} {o["bb"][2]-o["bb"][0]:.1f} {o["bb"][3]-o["bb"][1]+12:.1f}" preserveAspectRatio="none" aria-hidden="true" style="height:22px">{P(o["d"])}</svg>')(a["renglon 3"]),
"__OUT_JSON__":json.dumps(iso["outer"]),
"__GIANT__":fig(2,"giant"),"__PHOTO_FIG__":fig(1),"__INVERT__":fig(4,"invert"),
"__THUMB_A__":fig(3),"__THUMB_B__":fig(4),"__THUMB_C__":fig(1),"__FIGS_JSON__":json.dumps(iso["figs"])}
for k,v in R.items():
    assert k in t,k; t=t.replace(k,v)
open("index.html","w").write(t); print(len(t)//1024,"KB")
