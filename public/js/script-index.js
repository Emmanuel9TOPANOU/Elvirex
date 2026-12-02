document.addEventListener("DOMContentLoaded", function () {
    const part1El = document.getElementById("typing-part-1");
    const part2El = document.getElementById("typing-part-2");

    if (!part1El || !part2El) {
        return;
    }

    const text1 = "Propulsez votre marque avec ";
    const text2 = "l'excellence digitale.";
    const speed = 45;
    let index1 = 0;
    let index2 = 0;

    function typePart1() {
        if (index1 < text1.length) {
            part1El.textContent += text1.charAt(index1);
            index1++;
            setTimeout(typePart1, speed);
        } else {
            setTimeout(typePart2, speed);
        }
    }

    function typePart2() {
        if (index2 < text2.length) {
            part2El.textContent += text2.charAt(index2);
            index2++;
            setTimeout(typePart2, speed);
        } else {
            setTimeout(() => {
                part1El.textContent = "";
                part2El.textContent = "";
                index1 = 0;
                index2 = 0;
                typePart1();
            }, 5000);
        }
    }

    typePart1();
});