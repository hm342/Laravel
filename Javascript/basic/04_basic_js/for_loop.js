// for of loop

// example 1

const arr = [1,2,3,4,5,6]
for (const ar of arr) {
    //console.log(`number is ${ar}`);
    
}

// example 2

const greeting = "Hello world!"
for (const greet of greeting) {
    //console.log(`greet is ${greet}`);
    
}

// map

const map = new Map()
map.set('IN', "INDIA")
map.set('FR', "FRANCE")
map.set('USA', "UNITED STATE OF AMERICA")
map.set('UAE', "DUBAI")

//console.log(map)

for (const [mymap , value] of map) {
    //console.log(mymap,':-', value);
    
}

const object = {
    Type1: "USA",
    Type2: "uae"
}

// for (const [obj,value] of object) {    // you can not use loop for object
//     console.log(obj,':-',value);
    
// }
// we use hear for in loop

// for in loop    

for (const key in object) {
    //console.log(key)           // it is give only key
}

for (const key in object) {
    //console.log(object[key])   // it is give only value
}

for (const key in object) {
    //console.log(`${key} type for ${object[key]}`)   // it  gave both key and values
}

// for each loop

const coading = ['js','py','ruby','c','c++']

// type 1

// coading.forEach( function (value) {
//     console.log(value);             
// } );

// type 2  :-  using arrow function

// coading.forEach( (value) => {
//     console.log(value)                     
// } )

// type 3  :-  by refering function

// function print(item){
//     console.log(item)
// }

// coading.forEach(print);

// coading.forEach((item, index, arr)=>{
//     console.log(item,index,arr);
    
// })

 
const arrobject = [
    {
        filename: 'javascript',
        foldername: 'js'
    },
    {
        filename: 'python',
        foldername: 'py'
    },
    {
        filename: 'cpp',
        foldername: 'c'
    }
]
arrobject.forEach((arrobject) => {
    console.log(arrobject.filename)
})
