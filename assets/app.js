// import './bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.scss';

    const range = document.querySelector("#filter_survivant_puissance");
    const puissance = document.querySelector("#label_puissance");


range.addEventListener('change', function() {
    puissance.innerHTML = "Puissance : " + range.value;
})

document.addEventListener('DOMContentLoaded', function() {
    puissance.innerHTML = "Puissance : " + range.value;
})