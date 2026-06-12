const registrationDeadline =
    new Date("July 20, 2026 23:59:59").getTime();

const countdown = setInterval(() => {

    const now = new Date().getTime();
    const distance = registrationDeadline - now;

    if (distance <= 0) {
        clearInterval(countdown);

        document.querySelector(".countdown").innerHTML =
            "❌ Registration Closed";

        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));

    const hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24)) /
        (1000 * 60 * 60)
    );

    const minutes = Math.floor(
        (distance % (1000 * 60 * 60)) /
        (1000 * 60)
    );

    const seconds = Math.floor(
        (distance % (1000 * 60)) /
        1000
    );

    document.getElementById("days").textContent = days;
    document.getElementById("hours").textContent = hours;
    document.getElementById("minutes").textContent = minutes;
    document.getElementById("seconds").textContent = seconds;

}, 1000);



const modal =
    document.getElementById("registerModal");

document
    .getElementById("openRegister")
    .addEventListener("click", function(e){

        e.preventDefault();

        modal.classList.add("active");
});

document
    .querySelector(".close-modal")
    .addEventListener("click", function(){

        modal.classList.remove("active");
});

window.addEventListener("click", function(e){

    if(e.target === modal){
        modal.classList.remove("active");
    }
});

