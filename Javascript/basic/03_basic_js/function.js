// function w(){
//    let a = "harshit"
//    console.log(a)
// }
// w();

// function add(num1,num2){
//     console.log(num1+num2)
// }
// add(3,4)

function add(num1, num2){
    // type 1
//     let result = num1+num2  
//     return result
//  type 2
   return num1+num2
}

const result = add(3,4)
//console.log("Result", result)

function userlogin(username){
    return `${username} just logged in`   
}

//console.log(userlogin("harshit"));

function arrayuse(...num1){   // ...a hear it use as rest operator
  return num1  
}

//console.log(arrayuse(200,300,400))


const user = {
    name:"harshit",
    price: 199
}

function handleobject(anyobject){
    console.log(`username is ${anyobject.name} price is ${anyobject.price}`)
}
// handleobject(user)
handleobject({
    name:"sam",
    price:399
})



const mynewarray = [200,300,500,344,400]
function handelarray(getarray){
    return getarray[1]
}
console.log(handelarray(mynewarray))




function handlearrayfunction(passarray){
    return passarray[0]
}
console.log(handlearrayfunction([200,300,400,500]))
