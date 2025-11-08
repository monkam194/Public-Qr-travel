//  sélectionner un siège
const bestSeats = document.querySelectorAll('.recap-heure .date .seat-select .sieges .best-seat');
const normalSeats = document.querySelectorAll('.recap-heure .date .seat-select .sieges .normal-seat'); 
const siegeNums = document.querySelectorAll('.seat-select-right .info-siege .info-siege-top .siege-num'); 
const hiddens = document.querySelectorAll('.seat-select-right .info-siege .info-siege-top .siege-num .hidden');
const visibles = document.querySelectorAll('.seat-select-right .info-siege .info-siege-top .siege-num .visible');
let index = 0;
let index_2 = 0;
var clicked = [];
var selected = [];

//selection des sièges les plus chère
bestSeats.forEach(bestSeat => {
    bestSeat.addEventListener('click', () => {
        index = bestSeat.getAttribute('data-anim');
        if (clicked.length < 3) {
            if(bestSeat.classList.contains('active')){
                bestSeat.classList.remove('active');
                clicked = clicked.filter(item => item !== index);
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        siegeNums[i].classList.remove('active'); 
                    }
                    

                }
                for (let i = 0; i < selected.length; i++) {
                    if(selected[i] == index){
                        siegeNums[i].classList.add('active');
                        hiddens[i].classList.remove('active');
                        visibles[i].classList.remove('active');
                        break;
                    }
                    
        
                }
                
                
            }else{
                bestSeat.classList.add('active');
                clicked.push(bestSeat.getAttribute('data-anim'));
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        if (hiddens[i].classList.contains('active')) {
                            for (let a = 0; a < normalSeats.length; a++) {
                                if(normalSeats[a].getAttribute('data-anim') == selected[i]){
                                    normalSeats[a].classList.remove('active'); 
                                }
                                
            
                            }
                            for (let a = 0; a < bestSeats.length; a++) {
                                if(bestSeats[a].getAttribute('data-anim') == selected[i]){
                                    bestSeats[a].classList.remove('active');
                                }
                                  
                                
                            }
                            clicked = clicked.filter(item => item !== clicked[i]);
                            selected = selected.filter(item => item !== selected[i]);
                        }
                        siegeNums[i].classList.remove('active'); 
                        hiddens[i].classList.add('active');
                        visibles[i].classList.add('active');
                        if (siegeNums[i+1] == undefined) {
                            siegeNums[0].classList.add('active');
                        }else{
                            siegeNums[i+1].classList.add('active');
                        } 
                        selected.push(index);
                        break; 
                    }
                    
        
                }
            }
            
        }else{
            if(bestSeat.classList.contains('active')){
                bestSeat.classList.remove('active');
                clicked = clicked.filter(item => item !== index);
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        siegeNums[i].classList.remove('active'); 
                    }
                    

                }
                for (let i = 0; i < selected.length; i++) {
                    if(selected[i] == index){
                        siegeNums[i].classList.add('active');
                        hiddens[i].classList.remove('active');
                        visibles[i].classList.remove('active');
                        break;
                    }
                    
        
                }
            }else{
                for (let i = 0; i < normalSeats.length; i++) {
                    if(normalSeats[i].getAttribute('data-anim') == clicked[0]){
                        normalSeats[i].classList.remove('active'); 
                    }
                    

                }
                for (let i = 0; i < bestSeats.length; i++) {
                    if(bestSeats[i].getAttribute('data-anim') == clicked[0]){
                        bestSeats[i].classList.remove('active');
                    }
                      
                    
                }
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        siegeNums[i].classList.remove('active'); 
                        if (siegeNums[i+1] == undefined) {
                            siegeNums[0].classList.add('active');
                        }else{
                            siegeNums[i+1].classList.add('active');
                        } 
                        selected.push(index_2);
                        selected = selected.slice(1);
                        break; 
                    }
                    
        
                }
                bestSeat.classList.add('active');
                clicked.push(bestSeat.getAttribute('data-anim'));
                clicked = clicked.slice(1);
                
            }
            
            
            
        }
        console.log(selected);
        
        
        
    })
})
//selection des sièges les moins chère
normalSeats.forEach(normalSeat => {
    normalSeat.addEventListener('click', () => {
        index_2 = normalSeat.getAttribute('data-anim');
        if (clicked.length < 3) {
            if(normalSeat.classList.contains('active')){
                normalSeat.classList.remove('active');
                clicked = clicked.filter(item => item !== index_2);
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        siegeNums[i].classList.remove('active'); 
                    }
                    

                }
                for (let i = 0; i < selected.length; i++) {
                    if(selected[i] == index_2){
                        siegeNums[i].classList.add('active');
                        hiddens[i].classList.remove('active');
                        visibles[i].classList.remove('active');
                    }
                    
        
                }
            }else{
                normalSeat.classList.add('active');
                clicked.push(normalSeat.getAttribute('data-anim'));
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        if (hiddens[i].classList.contains('active')) {
                            for (let a = 0; a < normalSeats.length; a++) {
                                if(normalSeats[a].getAttribute('data-anim') == selected[i]){
                                    normalSeats[a].classList.remove('active'); 
                                }
                                
            
                            }
                            for (let a = 0; a < bestSeats.length; a++) {
                                if(bestSeats[a].getAttribute('data-anim') == selected[i]){
                                    bestSeats[a].classList.remove('active');
                                }
                                  
                                
                            }
                            clicked = clicked.filter(item => item !== clicked[i]);
                            selected = selected.filter(item => item !== selected[i]);
                        }
                        hiddens[i].classList.add('active');
                        visibles[i].classList.add('active');
                        siegeNums[i].classList.remove('active'); 
                        if (siegeNums[i+1] == undefined) {
                            siegeNums[0].classList.add('active');
                        }else{
                            siegeNums[i+1].classList.add('active');
                        } 
                        selected.push(index_2);
                        break; 
                    }
                    
        
                }
                
            }
        }else{
           
            
            if(normalSeat.classList.contains('active')){
                normalSeat.classList.remove('active');
                clicked = clicked.filter(item => item !== index_2);
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        siegeNums[i].classList.remove('active'); 
                    }
                    

                }
                for (let i = 0; i < selected.length; i++) {
                    if(selected[i] == index_2){
                        siegeNums[i].classList.add('active');
                        hiddens[i].classList.remove('active');
                        visibles[i].classList.remove('active');
                        break;
                    }
                    
        
                }
            }else{
                for (let i = 0; i < bestSeats.length; i++) {
                    if(bestSeats[i].getAttribute('data-anim') == clicked[0]){
                        bestSeats[i].classList.remove('active');
                    }
                      
                    
                }
                for (let i = 0; i < normalSeats.length; i++) {
                    if(normalSeats[i].getAttribute('data-anim') == clicked[0]){
                        normalSeats[i].classList.remove('active');
                    }
                      
                    
                }
                for (let i = 0; i < siegeNums.length; i++) {
                    if(siegeNums[i].classList.contains('active')){
                        siegeNums[i].classList.remove('active'); 
                        if (siegeNums[i+1] == undefined) {
                            siegeNums[0].classList.add('active');
                        }else{
                            siegeNums[i+1].classList.add('active');
                        } 
                        selected.push(index_2);
                        selected = selected.slice(1);
                        break; 
                    }
                    
        
                }
                normalSeat.classList.add('active');
                clicked.push(normalSeat.getAttribute('data-anim'));
                clicked = clicked.slice(1);
                
            }
            
            
            
        }
        
        
        console.log(clicked);
    })
})
//selection d'un passager 
siegeNums.forEach(siegeNum => {
    siegeNum.addEventListener('click', () => {
        if (siegeNum.classList.contains('active')) {
            
        }else{
            for (let i = 0; i < siegeNums.length; i++) {
                if(siegeNums[i].classList.contains('active')){
                    siegeNums[i].classList.remove('active'); 
                    break; 
                }
                
    
            }
            
            siegeNum.classList.add('active');
        }
    })
})