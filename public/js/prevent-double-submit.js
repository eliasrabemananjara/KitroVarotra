document.querySelectorAll("form[data-prevent-double-submit]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (event.defaultPrevented) return;

    if (form.dataset.submitting === "true") {
      event.preventDefault();
      return;
    }

    form.dataset.submitting = "true";
    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
      button.disabled = true;
    });
  });
});
