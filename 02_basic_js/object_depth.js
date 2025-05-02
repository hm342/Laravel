// singleton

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
 
 console.log(jsuser.email)  // access a object
 console.log(jsuser["email"]) // same accessing the object
 console.log(jsuser["fullname"])
 console.log(jsuser[mysym]);

Object.freeze(jsuser)  // this is use for freeze valur mean noone can change value
jsuser.email = "mishra@gmail.com" // for change value
console.log(jsuser["email"]);
console.log(jsuser)

