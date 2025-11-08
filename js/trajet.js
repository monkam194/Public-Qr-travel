
//menu onglet classe du voyage
const onglets = document.querySelectorAll('.onglet');
const contenu = document.querySelectorAll('.contenu ');
let index = 0;

onglets.forEach(onglet => {

    onglet.addEventListener('click', () => {

        if(onglet.classList.contains('active')){
            return;
        }
        else{
            onglet.classList.add('active');
        }

        index = onglet.getAttribute('data-anim');

        for (let i = 0; i < onglets.length; i++) {
            if (onglets[i].getAttribute('data-anim') != index) {
                onglets[i].classList.remove('active');

            }
            
        }

        for (let j = 0; j < contenu.length; j++) {
            if (contenu[j].getAttribute('data-anim') == index) {
                contenu[j].classList.add('activeContenu');

            }else{
                contenu[j].classList.remove('activeContenu');

            }
            
        }

    })

    

})
let subMenu_trajet = document.getElementById("subMenu");

function toggleMenu() {
    subMenu_trajet.classList.toggle("open-menu");
}
//recherche de ville intelligente
//getting all variable required
const searchWrapper_3 = document.querySelector(".search-input");
const inputBox_3 = searchWrapper_3.querySelector("#depart");
const suggBox_3 = searchWrapper_3.querySelector(".autocom-box");

//if users press any key
inputBox_3.onkeyup = (e)=>{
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
        searchWrapper_3.classList.add("active"); //show auto complete Box
        showSuggestions(emptyArray);
        let allList = suggBox_3.querySelectorAll("li");
        for (let i = 0; i < allList.length; i++) {
            //adding onclick attribute in each li tag
             allList[i].setAttribute("onclick", "select(this)");
            
        }
    }else{
        searchWrapper_3.classList.remove("active");//hide  auto complete Box
    }
    
}
function select(element){
    let selectUserData = element.textContent;
    inputBox_3.value = selectUserData; //passing the user selected list item data in texfield  
    searchWrapper_3.classList.remove("active");//hide  auto complete Box
}

function showSuggestions(list) {
    let listData;
    if(!list.length){
        listData = ' Nous ne trouvons pas votre ville ';
    }else{
        listData = list.join('');
    }
    suggBox_3.innerHTML = listData;
}
//same for destination

//getting all variable required
const searchWrapper_4 = document.querySelector(".search-input_2");
const inputBox_4 = searchWrapper_4.querySelector("#destination");
const suggBox_4 = searchWrapper_4.querySelector(".autocom-box_2");

//if users press any key destination
inputBox_4.onkeyup = (e)=>{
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
        searchWrapper_4.classList.add("active"); //show auto complete Box
        showSuggestions_2(emptyArray);
        let allList = suggBox_4.querySelectorAll("li");
        for (let i = 0; i < allList.length; i++) {
            //adding onclick attribute in each li tag
             allList[i].setAttribute("onclick", "select_2(this)");
            
        }
    }else{
        searchWrapper_4.classList.remove("active");//hide  auto complete Box
    }
    
}
function select_2(element){
    let selectUserData = element.textContent;
    inputBox_4.value = selectUserData; //passing the user selected list item data in texfield  
    searchWrapper_4.classList.remove("active");//hide  auto complete Box
}

function showSuggestions_2(list) {
    let listData;
    if(!list.length){
        listData = ' Nous ne trouvons pas votre ville ';
    }else{
        listData = list.join('');
    }
    suggBox_4.innerHTML = listData;
}
//same for the responsive search box
//recherche de ville intelligente
//getting all variable required
const searchWrapper_5 = document.querySelector(".search-input_3");
const inputBox_5 = searchWrapper_5.querySelector("#depart_2");
const suggBox_5 = searchWrapper_5.querySelector(".autocom-box_3");

//if users press any key
inputBox_5.onkeyup = (e)=>{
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
        searchWrapper_5.classList.add("active"); //show auto complete Box
        showSuggestions_3(emptyArray);
        let allList = suggBox_5.querySelectorAll("li");
        for (let i = 0; i < allList.length; i++) {
            //adding onclick attribute in each li tag
             allList[i].setAttribute("onclick", "select_3(this)");
            
        }
    }else{
        searchWrapper_5.classList.remove("active");//hide  auto complete Box
    }
    
}
function select_3(element){
    let selectUserData = element.textContent;
    inputBox_5.value = selectUserData; //passing the user selected list item data in texfield  
    searchWrapper_5.classList.remove("active");//hide  auto complete Box
}

function showSuggestions_3(list) {
    let listData;
    if(!list.length){
        listData = ' Nous ne trouvons pas votre ville ';
    }else{
        listData = list.join('');
    }
    suggBox_5.innerHTML = listData;
}
//same for destination

//getting all variable required
const searchWrapper_6 = document.querySelector(".search-input_4");
const inputBox_6 = searchWrapper_6.querySelector("#destination_2");
const suggBox_6 = searchWrapper_6.querySelector(".autocom-box_4");

//if users press any key destination
inputBox_6.onkeyup = (e)=>{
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
        searchWrapper_6.classList.add("active"); //show auto complete Box
        showSuggestions_4(emptyArray);
        let allList = suggBox_6.querySelectorAll("li");
        for (let i = 0; i < allList.length; i++) {
            //adding onclick attribute in each li tag
             allList[i].setAttribute("onclick", "select_4(this)");
            
        }
    }else{
        searchWrapper_6.classList.remove("active");//hide  auto complete Box
    }
    
}
function select_4(element){
    let selectUserData = element.textContent;
    inputBox_6.value = selectUserData; //passing the user selected list item data in texfield  
    searchWrapper_6.classList.remove("active");//hide  auto complete Box
}

function showSuggestions_4(list) {
    let listData;
    if(!list.length){
        listData = ' Nous ne trouvons pas votre ville ';
    }else{
        listData = list.join('');
    }
    suggBox_6.innerHTML = listData;
}
// date picker and toggle menu

config = {
    
    minDate: "today",
    dateFormat: "d/m/Y",
    
    
}
flatpickr("#date", config);

//animation onclick modifier votre recherche

function afficher(){
    var boite = document.querySelector(".boite");
    boite.classList.toggle("active");
     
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

/*ajouté et réduire le nombre de passagé (responsive)*/

const plus_2 = document.querySelector(".plus_2"),
minus_2 = document.querySelector(".minus_2"),
num_2 = document.querySelector(".num_2");
const plusButton_2 = document.querySelector("span.plus_2 i");
const minusButton_2 = document.querySelector("span.minus_2 i");



let b = 1;

plus_2.addEventListener("click", ()=>{
    if(b<7){
        b++;
        b = (b < 10) ? "0" + b : b;
        num_2.innerText = b;
        minusButton_2.classList.remove('active');
    }else if(b=7){
        b++;
        b = (b < 10) ? "0" + b : b;
        num_2.innerText = b;
        plusButton_2.classList.add('active');
    }
    
});

minus_2.addEventListener("click", ()=>{
    if(b>2){
        b--;
        b = (b < 10) ? "0" + b : b;
        num_2.innerText = b;
        plusButton_2.classList.remove('active');
    }
    else if(b=2){
        b--;
        b = (b < 10) ? "0" + b : b;
        num_2.innerText = b;
        minusButton_2.classList.add('active');
    }
    
});

//animation onclick choisir le nombre de passager

function changerNombrePassager_2(){
    var wrapper_2 = document.querySelector(".wrapper_2");
    wrapper_2.classList.toggle("active");
     
}
//animation onclick ajouter le nombre de passager(responsive)

const nombrePassager_2 = document.querySelector(".nombrePassager_2");
const inputBoite_2 = nombrePassager_2.querySelector("#passager-responsive");


function nbrePassager_2(){
    inputBoite_2.value = b; //passing the user selected list item data in texfield  
}

