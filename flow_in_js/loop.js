//loop

// syntex

// for (let i = 0; j < array.length; index++) {
//     const element = array[index];
    
// }

// example := 1

for (let i = 0; i <= 10; i++) {
    if (i == 5) {
        console.log(`5 is best`);
        
    }
    console.log(i);
    
}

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

for (let i = 1; i <= 10; i++) {
    console.log(`table 1 to 10 = table ${i}`);
    
    for (let j = 1; j <= 10; j++) {
        console.log(i + '*' + j + '=' + i*j);
        
        
    }
    
}