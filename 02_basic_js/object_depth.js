// object literals

const mysym = Symbol("key1") // use it in jsuser as a symbol key

const jsuser = {
    name: "harshit",
    //mysym: "keyone",   // typeof in this way it give string
    [mysym]: "keyone",   // right way to access a symbol
    "fullname": "Harshit Mishra",
    age: 19,
    location: "jaipur",
    email: "harshit@gmail.com"

}
 
//  console.log(jsuser.email)  // access a object
//  console.log(jsuser["email"]) // same accessing the object
//  console.log(jsuser["fullname"])
//  console.log(jsuser[mysym]);

// Object.freeze(jsuser)  // this is use for freeze valur mean noone can change value
// jsuser.email = "mishra@gmail.com" // for change value
// console.log(jsuser["email"]);
// console.log(jsuser)

//function object

// jsuser.greeting = function(){
//     console.log("Hello js user"); 
// }
// console.log(jsuser.greeting());

// jsuser.greeting2 = function(){
//     console.log(`Hello js user.${this. name}`);  // this = refer any data from object
// }
// console.log(jsuser.greeting2());




// +++++++++++++++ singletoon ++++++++++++++


// const tinderuser = new Object()
// console.log(tinderuser);

//        same

const tinderuser = {}


tinderuser.id = "123abc"
tinderuser.name = "Jammy"
tinderuser.isloggedIN = false
//console.log(tinderuser);

const regularuser = {
    email: "NoN@gmail.com",
    userdetails: {
        fullname: {
            firstname: "Harshit",
            lastname: "Mishra"
        }
    }
}

// accessing object in object by (.)

console.log(regularuser); 
console.log(regularuser.userdetails);
console.log(regularuser.userdetails.fullname);
console.log(regularuser.userdetails.fullname.firstname);

