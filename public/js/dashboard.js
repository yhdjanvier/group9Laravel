// dashboard.js - numbers in the cards count up (cosmetic only)
(function ()
{
    var els = document.querySelectorAll("[data-count]");
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduce) { return; }

    function animate(el)
    {
        var target = parseInt(el.getAttribute("data-count"), 10);
        if (isNaN(target)) { return; }
        var start = null;
        var duration = 1000;
        el.textContent = "0";
        function step(t)
        {
            if (start === null) { start = t; }
            var p = Math.min((t - start) / duration, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased);
            if (p < 1) { requestAnimationFrame(step); } else { el.textContent = target; }
        }
        requestAnimationFrame(step);
    }

    setTimeout(function ()
    {
        for (var i = 0; i < els.length; i++) { animate(els[i]); }
    }, 900);
})();
