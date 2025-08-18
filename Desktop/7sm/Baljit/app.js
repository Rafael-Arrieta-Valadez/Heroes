import express from 'express';

const app = express();
const port = 3000;


app.get("/",(req,res)=>{
    res.send("Bienvenido a mi API")
});


app.listen(port,()=>{
    HTMLFormControlsCollection.log("servidor escuchandi en ouerto 3000")
});