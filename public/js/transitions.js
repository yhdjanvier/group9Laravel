// transitions.js - card flip between pages (cosmetic only)
// Leaving a page : the card flips edge-on, then the next page loads.
// Arriving       : the next page's card continues the flip.
// It only adds the classes "flip-out" / "flip-in" on <html>; the animation is in css/style.css.
(function ()
{
    var KEY = "g9flip";
    var leaving = false;
    var root = document.documentElement;
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // ---- arriving ----
    var flag = null;
    try { flag = sessionStorage.getItem(KEY); sessionStorage.removeItem(KEY); } catch (e) {}
    if (flag && !reduce) { root.classList.add("flip-in"); }

    // ---- leaving ----
    function go(url)
    {
        if (leaving) { return; }
        if (reduce) { window.location.href = url; return; }
        leaving = true;
        try { sessionStorage.setItem(KEY, "1"); } catch (e) {}
        root.classList.remove("flip-in");
        root.classList.add("flip-out");
        setTimeout(function () { window.location.href = url; }, 550);
    }
    window.doorNavigate = go;   // name kept: login.js uses it

    document.addEventListener("click", function (e)
    {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
        var a = e.target.closest ? e.target.closest("a[href]") : null;
        if (!a || a.target === "_blank" || a.hasAttribute("download")) { return; }
        if (a.closest(".pagination")) { return; }
        var href = a.getAttribute("href");
        if (!href || href.charAt(0) === "#" || href.indexOf("javascript:") === 0) { return; }
        if (a.host !== window.location.host) { return; }
        e.preventDefault();
        go(a.href);
    });

    // Back button (page restored from cache): never leave the card turned
    window.addEventListener("pageshow", function (e)
    {
        if (e.persisted)
        {
            leaving = false;
            root.classList.remove("flip-out");
            root.classList.remove("flip-in");
        }
    });
})();
