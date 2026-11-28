// common.js - small helpers used by all pages
function showMessage(text, success)
{
    var box = document.getElementById("message");
    box.textContent = text;
    box.className = "msg " + (success ? "success" : "fail");
    box.hidden = false;
    // restart the message animation every time
    box.style.animation = "none";
    void box.offsetWidth;
    box.style.animation = "";
}

// sends the form (with its @csrf token) to the form's action URL and gives the text answer to the callback
function sendForm(form, url, button, callback)
{
    button.disabled = true;
    fetch(url, { method: "POST", body: new FormData(form), headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(function (response)
        {
            if (response.status === 419)
            {
                return "Page expired. Please refresh the page and try again.";
            }
            return response.text();
        })
        .then(function (text) { button.disabled = false; callback(text.trim()); })
        .catch(function () { button.disabled = false; showMessage("Network error. Please try again.", false); });
}
