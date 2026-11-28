document.getElementById("forgotForm").addEventListener("submit", function (e)
{
    e.preventDefault();
    var form = this;
    sendForm(form, form.action, document.getElementById("forgotBtn"), function (answer)
    {
        if (answer === "OK")
        {
            showMessage("A new password (random number) was sent to your email. Use it to login.", true);
            form.reset();
        }
        else
        {
            showMessage(answer, false);
        }
    });
});
