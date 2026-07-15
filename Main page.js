/*** Модольное коно */
function openPopup() {document.getElementById('openPopup').addEventListener('click', function() {
    document.getElementById('popup').style.display = 'block';
    document.body.style.overflow = "hidden";
   
});}''

function closePopup(){document.getElementById('closePopup').addEventListener('click', function() {
    document.getElementById('popup').style.display = 'none';
    document.body.style.overflow = "initial";
});};
/*** Конец кода модольного кона */

function toggleColor(button) {
    var buttons = document.getElementsByClassName('TimeBut');

    // Убираем цвет со всех кнопок
    for (var i = 0; i < buttons.length; i++) {
      buttons[i].style.backgroundColor = '';
    }

    // Устанавливаем цвет для нажатой кнопки
    button.style.backgroundColor = 'rgb(0, 226, 9)';
  }