//getting all variable required
const searchWrapper = document.querySelector(".search-input");
const inputBox = searchWrapper.querySelector("#depart");
const suggBox = searchWrapper.querySelector(".autocom-box");

//if users press any key
inputBox.onkeyup = (e)=>{
    let userData = e.target.value; //data writing
    let emptyArray = [];
    if (userData) {
        emptyArray = suggestions.filter((data)=>{
            //the filter
            return data.toLocaleLowerCase().startsWith(userData.toLocaleLowerCase());
        });
        emptyArray = emptyArray.map((data)=>{
            return data = '<li>' + data + '</li>';
        });
        console.log(emptyArray);
        searchWrapper.classList.add("active"); //show auto complete Box
        showSuggestions(emptyArray);
        let allList = suggBox.querySelectorAll("li");
        for (let i = 0; i < allList.length; i++) {
            //adding onclick attribute in each li tag
             allList[i].setAttribute("onclick", "select(this)");
            
        }
    }else{
        searchWrapper.classList.remove("active");//hide  auto complete Box
    }
    
}
function select(element){
    let selectUserData = element.textContent;
    inputBox.value = selectUserData; //passing the user selected list item data in texfield  
    searchWrapper.classList.remove("active");//hide  auto complete Box
}

function showSuggestions(list) {
    let listData;
    if(!list.length){
        listData = ' Nous ne trouvons pas votre ville ';
    }else{
        listData = list.join('');
    }
    suggBox.innerHTML = listData;
}

//same for destination

//getting all variable required
const searchWrapper_2 = document.querySelector(".search-input_2");
const inputBox_2 = searchWrapper_2.querySelector("#destination");
const suggBox_2 = searchWrapper_2.querySelector(".autocom-box_2"); 

//if users press any key destination
inputBox_2.onkeyup = (e)=>{
    let userData = e.target.value; //data writing
    let emptyArray = [];
    if (userData) {
        emptyArray = suggestions.filter((data)=>{
            //the filter
            return data.toLocaleLowerCase().startsWith(userData.toLocaleLowerCase());
        });
        emptyArray = emptyArray.map((data)=>{
            return data = '<li>' + data + '</li>';
        });
        console.log(emptyArray);
        searchWrapper_2.classList.add("active"); //show auto complete Box
        showSuggestions_2(emptyArray);
        let allList = suggBox_2.querySelectorAll("li");
        for (let i = 0; i < allList.length; i++) {
            //adding onclick attribute in each li tag
            allList[i].setAttribute("onclick", "select_2(this)");

        }
    }else{
        searchWrapper_2.classList.remove("active");//hide  auto complete Box
    }
    
}
function select_2(element){
    let selectUserData = element.textContent;
    inputBox_2.value = selectUserData; //passing the user selected list item data in texfield  
    searchWrapper_2.classList.remove("active");//hide  auto complete Box
}

function showSuggestions_2(list) {
    let listData;
    if(!list.length){
        listData = ' Nous ne trouvons pas votre ville ';
    }else{
        listData = list.join('');
    }
    suggBox_2.innerHTML = listData;
}
/*responsive menu*/
var toggle_menu = document.querySelector('.responsive-menu');
var menu = document.querySelector('.menu')
toggle_menu.onclick = function() {
    toggle_menu.classList.toggle('active');
    menu.classList.toggle('responsive')

}


// date picker and toggle menu
const dateWrapper = document.querySelector(".date-input");
const inputBox_3 = dateWrapper.querySelector("#date");

let subMenu = document.getElementById("subMenu");

function toggleMenu() {
    subMenu.classList.toggle("open-menu");
}
config = {
    
    minDate: "today",
    dateFormat: "d/m/Y",
    
}
flatpickr("#date", config);

/*responsive menu*/
var toggle_menu = document.querySelector('.responsive-menu');
var menu = document.querySelector('.menu')
toggle_menu.onclick = function() {
    toggle_menu.classList.toggle('active');
    menu.classList.toggle('responsive')

}
/*ajouté et réduire le nombre de passagé*/

const plus = document.querySelector(".plus"),
minus = document.querySelector(".minus"),
num = document.querySelector(".num");
const plusButton = document.querySelector("span.plus i");
const minusButton = document.querySelector("span.minus i");



let a = 1;

plus.addEventListener("click", ()=>{
    if(a<7){
        a++;
        a = (a < 10) ? "0" + a : a;
        num.innerText = a;
        minusButton.classList.remove('active');
    }else if(a=7){
        a++;
        a = (a < 10) ? "0" + a : a;
        num.innerText = a;
        plusButton.classList.add('active');
    }
    
});

minus.addEventListener("click", ()=>{
    if(a>2){
        a--;
        a = (a < 10) ? "0" + a : a;
        num.innerText = a;
        plusButton.classList.remove('active');
    }
    else if(a=2){
        a--;
        a = (a < 10) ? "0" + a : a;
        num.innerText = a;
        minusButton.classList.add('active');
    }
    
});

//animation onclick choisir le nombre de passager

function changerNombrePassager(){
    var wrapper = document.querySelector(".wrapper");
    wrapper.classList.toggle("active");
     
}
//animation onclick ajouter le nombre de passager

const nombrePassager = document.querySelector(".nombrePassager");
const inputBoite = nombrePassager.querySelector("#passager");


function nbrePassager(){
    inputBoite.value = a; //passing the user selected list item data in texfield  
}




