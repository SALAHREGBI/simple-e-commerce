// JavaScript code
document.addEventListener("DOMContentLoaded", function(event) {
    const text = "Découvrez notre partenariat avec des fournisseurs de vêtements de qualité";
    let index = 0;
    const typingElement = document.getElementById("typingText");

    function typeWriter() {
        if (index < text.length) {
            typingElement.innerHTML += text.charAt(index);
            index++;
            setTimeout(typeWriter, 10); 
        }
    }

    typeWriter();
});

