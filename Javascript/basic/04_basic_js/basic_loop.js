//loop

// +++++++for loop

// syntex

// for (let i = 0; j < array.length; index++) {
//     const element = array[index];
    
// }

// example := 1

// for (let i = 0; i <= 10; i++) {
//     if (i == 5) {
//         console.log(`5 is best`);
        
//     }
//     console.log(i);
    
// }

// example := 2
/*
for (let i = 0; i < 10; i++) {
    console.log(`outer value is ${i}`);
    
    for (let j = 0; j <= 10; j++) {
        console.log(`inner value is ${j}, inner value i is ${i}`);
        
    }
    
} 
*/

// example := 3
/*
for (let i = 1; i <= 10; i++) {
    console.log(`table 1 to 10 = table ${i}`);
    
    for (let j = 1; j <= 10; j++) {
        console.log(i + '*' + j + '=' + i*j);  
    }
    
}
*/

// example := 4

// let superhero = ["spiderman","superman","flash"]

// for (let index = 0; index < superhero.length; index++) {
//     const element = superhero[index];
//     console.log(element);
    
// }

// ++++ while loop

//example 1

let index = 0;
while (index <= 10) {
    //console.log(`values is ${index}`);
    index = index + 2
};

//example 2

let myarr = ['ironman','batman','thor']

let arr =0
while (arr < myarr.length) {
    //console.log(`super heros is ${myarr[arr]}`)
 
    arr = arr+1
}

// ++++ do while loop

// example 1

let number = 1
do {
    //console.log(`number is ${number}`);
    number++
} while (number <= 10);

// example 2

let number2 = 11  // do while print the 11 because it do first hen check condition
do {
    //console.log(`number is ${number2}`);
    number2++
} while (number2 <= 10);

//example 3

let hero = ['thor','spiderman','batman']
let array = 0;
do {
    console.log(`hero is ${hero[array]}`);
    array++
} while (array < hero.length);