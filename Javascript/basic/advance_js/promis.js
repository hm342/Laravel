const promisone = new Promise(function(resolve,reject){
    setTimeout(function(){
        console.log('async js first')
        resolve()   // to connect work after resolve
    },1000)
});

promisone.then(function(){
    console.log('async 1 is completed')
});

// second method

new Promise(function(resolve, reject){
    setTimeout(function(){
        console.log('async js second')
        resolve()
    },1000)
}).then(function(){
    console.log('async to completed')
});

// pass the resolve data

const promisetwo = new Promise(function(resolve,reject){
    setTimeout(function(){
        let error = false
        if (!error) {
            resolve({username: "Harshit", email: "harshit@mail.com"})
        }else{
            reject('something went wrong')
        }
    },1000)
});

promisetwo.then(function(user){       // then use for resolve
     console.log(user)
     return user.username
}).then(function(username){
    console.log(username);
}).catch(function(error){             // catch use for reject
    console.log(error); 
}).finally(function(){                // finelly will always run promise is either resolve or rejects
    console.log("promise is either resolve or reject")
})

// second method of promise consume

const promisethree = new Promise(function(resolve, reject){
       setTimeout(function(){
        let error = true
        if (!error) {
            resolve({username: "Harshit", password: "123"})
        }else{
            reject('js went wrong')
        }
    },1000)
})

async function consumepromisethree() {
    try {
        const response = await promisethree
        console.log(response);  
    } catch (error) {
        console.log(error)
    }
}

consumepromisethree(); 

fetch("https://jsonplaceholder.typicode.com/users")
  .then((response) => response.json())                     // change the response to real JS data
  .then((data) => console.log(data))                      // show the data
  .catch((err) => console.log("Error:", err));           // if it fails
