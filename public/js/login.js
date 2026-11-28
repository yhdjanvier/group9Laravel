document.getElementById("loginForm").addEventListener("submit", function (e)
{
    e.preventDefault();
    var form = this;
    sendForm(form, form.action, document.getElementById("loginBtn"), function (answer)
    {
        if (answer === "OK")
        {
            var target = form.getAttribute("data-redirect");
            if (window.doorNavigate) { doorNavigate(target); }
            else { window.location.href = target; }
        }
        else
        {
            showMessage(answer, false);
        }
    });
});
