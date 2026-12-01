/*
 * assets/js/keyspace.js
 * Client-side helpers: Show/Hide password, instant field validation,
 * the live password checklist, and the "?" help card.
 * PHP still validates everything on the server; this only gives faster feedback.
 */
(function () {
    "use strict";

    var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var NAME = /^[\p{L}][\p{L} .'\-]*$/u;

    var passwordRules = {
        length: function (v) { return v.length >= 8; },
        upper:  function (v) { return /[A-Z]/.test(v); },
        lower:  function (v) { return /[a-z]/.test(v); },
        number: function (v) { return /[0-9]/.test(v); },
        symbol: function (v) { return /[^A-Za-z0-9]/.test(v); }
    };

    /* ---------- Show / Hide password ---------- */
    document.querySelectorAll("[data-toggle]").forEach(function (button) {
        button.addEventListener("click", function () {
            var input = document.getElementById(button.getAttribute("data-toggle"));
            var show = input.type === "password";
            input.type = show ? "text" : "password";
            button.textContent = show ? "Hide" : "Show";
            button.setAttribute("aria-label", show ? "Hide password" : "Show password");
        });
    });

    /* ---------- Help card ---------- */
    var helpBtn = document.querySelector(".help-btn");
    var helpCard = document.getElementById("help-card");
    if (helpBtn && helpCard) {
        helpBtn.addEventListener("click", function () {
            var open = helpCard.hidden;
            helpCard.hidden = !open;
            helpBtn.setAttribute("aria-expanded", String(open));
        });
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") { helpCard.hidden = true; helpBtn.setAttribute("aria-expanded", "false"); }
        });
    }

    /* ---------- Validation ---------- */
    var form = document.querySelector("form[data-form]");
    if (!form) { return; }
    var mode = form.getAttribute("data-form");

    function value(id) {
        var el = form.querySelector("#" + id);
        return el ? el.value : "";
    }

    function rulesFor(id) {
        var v = value(id);
        var trimmed = v.trim();

        switch (id) {
        case "full_name":
            if (trimmed === "") { return "Please enter your full name."; }
            if (trimmed.length < 2 || trimmed.length > 60) { return "Full name must be between 2 and 60 characters."; }
            if (!NAME.test(trimmed)) { return "Use letters, spaces, periods, apostrophes, or hyphens only."; }
            return "";
        case "email":
            if (trimmed === "") { return "Please enter your email."; }
            if (!EMAIL.test(trimmed)) { return "Enter a valid email, like name@example.com."; }
            return "";
        case "password":
            if (mode === "login") { return v === "" ? "Please enter your password." : ""; }
            if (v === "") { return "Please create a password."; }
            var missing = Object.keys(passwordRules).filter(function (k) { return !passwordRules[k](v); });
            if (missing.length) { return "Password must have 8+ characters with uppercase, lowercase, a number, and a symbol."; }
            return "";
        case "confirm_password":
            if (v === "") { return "Please re-enter your password."; }
            if (v !== value("password")) { return "Passwords do not match."; }
            return "";
        }
        return "";
    }

    function paint(input, message) {
        var msg = document.getElementById(input.id + "-msg");
        input.classList.toggle("is-invalid", message !== "");
        input.classList.toggle("is-valid", message === "" && input.value !== "");
        if (message) {
            input.setAttribute("aria-invalid", "true");
            input.setAttribute("aria-describedby", input.id + "-msg");
        } else {
            input.removeAttribute("aria-invalid");
        }
        if (msg) {
            msg.textContent = message;
            msg.hidden = message === "";
        }
    }

    var inputs = Array.prototype.slice.call(form.querySelectorAll("input:not([type=hidden])"));

    inputs.forEach(function (input) {
        input.addEventListener("blur", function () {
            if (input.value !== "" || input.classList.contains("is-invalid")) {
                paint(input, rulesFor(input.id));
            }
        });
        input.addEventListener("input", function () {
            if (input.classList.contains("is-invalid")) { paint(input, rulesFor(input.id)); }
            if (input.id === "password") {
                updateChecklist();
                var confirm = form.querySelector("#confirm_password");
                if (confirm && confirm.value !== "") { paint(confirm, rulesFor("confirm_password")); }
            }
        });
    });

    /* live password checklist (register page) */
    var checklist = form.querySelector("[data-rules-for=password]");
    function updateChecklist() {
        if (!checklist) { return; }
        var v = value("password");
        checklist.classList.toggle("is-active", v !== "");
        checklist.querySelectorAll("[data-rule]").forEach(function (li) {
            li.classList.toggle("is-met", passwordRules[li.getAttribute("data-rule")](v));
        });
    }

    form.addEventListener("submit", function (event) {
        var firstBad = null;
        inputs.forEach(function (input) {
            var message = rulesFor(input.id);
            paint(input, message);
            if (message && !firstBad) { firstBad = input; }
        });
        if (firstBad) {
            event.preventDefault();
            firstBad.focus();
        }
    });
}());
