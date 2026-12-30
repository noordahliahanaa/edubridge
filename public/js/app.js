
document.addEventListener("DOMContentLoaded", function () {

    const languageSelect = document.getElementById("language");

    if (languageSelect) {

        // Restore the previously selected language
        const savedLanguage = localStorage.getItem("edubridge-language");

        if (savedLanguage) {
            languageSelect.value = savedLanguage;
        }

        // Save the selected language
        languageSelect.addEventListener("change", function () {

            localStorage.setItem(
                "edubridge-language",
                languageSelect.value
            );

            alert(
                "Language preference saved. Full translations are not available yet."
            );
        });
    }

});
