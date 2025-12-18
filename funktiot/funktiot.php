<?php


function recipeKuvaus($nro){

    switch ($nro){
        case 1:
            return "Fish & chips";
        case 2:
            return "Creamy pasta with fresh veggies";  
        case 3:
            return "Salmon fish & salad"; 
        case 4:
            return "Noodles & feta"; 
        case 5:
            return "Halluomi burger"; 
        case 6:
            return "Homemade pizza with cheesy crust";
        case 7:
            return "Sandwichs with garlic aioli";   
        case 8:
            return "Tortilla feast with fish or chicken";
        case 9:
            return "Nachos plate with cheese and veggies";   

        case 10:
            return "Soup with chees crisps(Parmozella) & seeds"; 
        
        case 11:
            return "Out, subway, kotiPizza, nepalese ?";  
            
        case 12:
            return "Lovely cheesy & creamy vegtable pies"; 
            
        case 13:
            return "Stuffed bread with veggies & rice & cheese for sure!";
            
        case 14:
            return "Homemade indian food with garlic bread";

        case 15:
            return "Halluomi & chicken & veggies skewers";

        default:
            return "I guess i dont know!";
        }                                                        
}

?>