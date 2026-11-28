var pass = document.getElementById("password");

// check the password rules while typing
function checkRules()
{
    var v = pass.value;
    var result = {
        length: v.length >= 6,
        upper: /[A-Z]/.test(v),
        lower: /[a-z]/.test(v),
        number: /[0-9]/.test(v),
        special: /[^A-Za-z0-9]/.test(v)
    };
    var items = document.querySelectorAll("#rules li");
    for (var i = 0; i < items.length; i++)
    {
        var rule = items[i].getAttribute("data-rule");
        items[i].className = result[rule] ? "ok" : "";
    }
    return result.length && result.upper && result.lower && result.number && result.special;
}
pass.addEventListener("input", checkRules);

document.getElementById("registerForm").addEventListener("submit", function (e)
{
    e.preventDefault();
    var form = this;
    var email = document.getElementById("email").value.trim();

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
    {
        showMessage("invalid email address", false);
        return;
    }
    if (!checkRules())
    {
        showMessage("Password must contain at least 6 characters, an uppercase letter, a lowercase letter, a number and a special character.", false);
        return;
    }
    if (pass.value !== document.getElementById("confirm").value)
    {
        showMessage("Passwords do not match.", false);
        return;
    }

    sendForm(form, form.action, document.getElementById("registerBtn"), function (answer)
    {
        if (answer === "OK")
        {
            showMessage("Registered! Open your email and click the activation link, then login.", true);
            form.reset();
            checkRules();
        }
        else
        {
            showMessage(answer, false);
        }
    });
});
