document.querySelectorAll('.counter').forEach(counter => {

    let target = +counter.dataset.target;

    let count = 0;

    let speed = target / 100;

    const update = () => {

        count += speed;

        if(count < target){

            counter.innerText = Math.floor(count);

            requestAnimationFrame(update);

        }else{

            counter.innerText = target;
        }
    };

    update();
});