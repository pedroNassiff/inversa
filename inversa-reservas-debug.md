A. Confirmá qué banner hay. En una ventana privada, entrá a inversaestudio.com y pegá esto en la Console:

scheme
	https
host
	consent.cookiebot.com
filename
	/uc.js


    scheme
	https
host
	consentcdn.cookiebot.com
filename
	/sdk/bc-v5.min.html


scheme
	https
host
	consent.cookiebot.com
filename
	/5fab0d1f-b906-4240-b1aa-da939b97b076/cc.js


scheme
	https
host
	consentcdn.cookiebot.com
filename
	/consentconfig/5fab0d1f-b906-4240-b1aa-da939b97b076/settings.json


scheme
	https
host
	consentcdn.cookiebot.com
filename
	/consentconfig/5fab0d1f-b906-4240-b1aa-da939b97b076/inversaestudio.com/configuration.js

scheme
	https
host
	consent.cookiebot.com
filename
	/uc.js


B.
head:
<script>
document.addEventListener("DOMContentLoaded", function() {
  const captchas = document.querySelectorAll('.et_pb_contact_captcha');
  captchas.forEach(function(el) {
    el.setAttribute('aria-label','Resultado de la operación de verificación');
  });
});
</script>

body: vacio


C.

<script id="insert-bsport-widget-cdn">!function (b, s, p, o, r, t) { typeof window.BsportWidget === "undefined" && !document.getElementById("bsport-widget-cdn") && !function () { m = b.createElement(s), m.id = "bsport-widget-cdn", m.src = p, b.getElementsByTagName("head")[0].appendChild(m) }() }(document, "script", "https://cdn.bsport.io/scripts/widget.js")</script>
    <script id="bsport-widget-mount">
        function MountBsportWidget(config, repeat=1) {
            if (repeat > 50) { return }
            if (!window.BsportWidget) {
                return setTimeout(() => {
                    MountBsportWidget(config,repeat+1)
                }, 100 * repeat || 1)
            }
            BsportWidget.mount(config)
        }
    </script>
    <script>
        MountBsportWidget({
                "parentElement": "bsport-widget-172358",
                "companyId": 5750,
                "franchiseId": null,
                "dialogMode": 1,
                "widgetType": "calendar", 
                "showFab": false,
                "fullScreenPopup": false,
                "styles":undefined,
                "config": {
                    "calendar": {}
                }  
            })
    </script>
<div id="bsport-widget-172358"></div>

nuevo snippet

<div id="bsport-widget-172358"></div>
<div id="bsport-fallback" style="display:none">
  <p>No pudimos cargar el calendario.</p>
<a class="et_pb_button" href="https://backoffice.bsport.io/m/Inversa/5750/calendar/?tabSelected=0&index=0" target="_blank" rel="noopener">Reservar en bsport</a>
</div>

<script id="bsport-widget-cdn" src="https://cdn.bsport.io/scripts/widget.js" data-cookieconsent="ignore" defer></script>
<script data-cookieconsent="ignore">
(function () {
  var CONTAINER_ID = 'bsport-widget-172358';
  var MAX_WAIT_MS = 8000;
  var started = Date.now();

  function showFallback() {
    var fb = document.getElementById('bsport-fallback');
    if (fb) fb.style.display = 'block';
  }

  function tryMount() {
    if (window.BsportWidget) {
      window.BsportWidget.mount({
        parentElement: CONTAINER_ID,
        companyId: 5750,
        franchiseId: null,
        dialogMode: 1,
        widgetType: 'calendar',
        showFab: false,
        fullScreenPopup: false,
        styles: undefined,
        config: { calendar: {} }
      });
      // si montó pero no renderizó nada, también mostramos el plan B
      setTimeout(function () {
        var el = document.getElementById(CONTAINER_ID);
        if (el && el.childElementCount === 0) showFallback();
      }, 5000);
      return;
    }
    if (Date.now() - started > MAX_WAIT_MS) return showFallback();
    setTimeout(tryMount, 200);
  }

  tryMount();
})();
</script>

ventana provada
sin tocar el banner
({
  consentimiento: typeof Cookiebot !== 'undefined' ? Cookiebot.consent : 'sin Cookiebot',
  modoBloqueo: document.getElementById('Cookiebot')?.dataset.blockingmode,
  origenCookiebot: document.getElementById('Cookiebot')?.outerHTML?.slice(0, 300),
  scriptBsportInyectado: !!document.getElementById('bsport-widget-cdn'),…
Object { consentimiento: {…}, modoBloqueo: "auto", origenCookiebot: '<script type="text/javascript" id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-implementation="wp" data-cbid="5fab0d1f-b906-4240-b1aa-da939b97b076" data-culture="ES" data-blockingmode="auto"></script>', scriptBsportInyectado: false, tipoScriptBsport: undefined, bsportCargado: "undefined", widgetRenderizado: 0 }


rechazando banner
({
  consentimiento: typeof Cookiebot !== 'undefined' ? Cookiebot.consent : 'sin Cookiebot',
  modoBloqueo: document.getElementById('Cookiebot')?.dataset.blockingmode,
  origenCookiebot: document.getElementById('Cookiebot')?.outerHTML?.slice(0, 300),
  scriptBsportInyectado: !!document.getElementById('bsport-widget-cdn'),…
Object { consentimiento: {…}, modoBloqueo: "auto", origenCookiebot: '<script type="text/javascript" id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-implementation="wp" data-cbid="5fab0d1f-b906-4240-b1aa-da939b97b076" data-culture="ES" data-blockingmode="auto"></script>', scriptBsportInyectado: false, tipoScriptBsport: undefined, bsportCargado: "undefined", widgetRenderizado: 0 }


aceptando todo:
({
  consentimiento: typeof Cookiebot !== 'undefined' ? Cookiebot.consent : 'sin Cookiebot',
  modoBloqueo: document.getElementById('Cookiebot')?.dataset.blockingmode,
  origenCookiebot: document.getElementById('Cookiebot')?.outerHTML?.slice(0, 300),
  scriptBsportInyectado: !!document.getElementById('bsport-widget-cdn'),…
Object { consentimiento: {…}, modoBloqueo: "auto", origenCookiebot: '<script type="text/javascript" id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-implementation="wp" data-cbid="5fab0d1f-b906-4240-b1aa-da939b97b076" data-culture="ES" data-blockingmode="auto"></script>', scriptBsportInyectado: true, tipoScriptBsport: "", bsportCargado: "function", widgetRenderizado: 17737 }
