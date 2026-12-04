import { useState, useEffect } from "react";

import DoadorService from "../services/DoadorService"
function Index(){
const [loading, setLoading] = useState(true)
const [error, setError] = useState(false)
const [doadores, setDoadores] = useState([])
const service = DoadorService()
async function load(service) {
    try{
        const dados = await service.listar()
        setDoadores(dados)
    }
    catch(error){
        console.log("erro:"+ error)
        setError(true)
    }
    finally{
        setLoading(false)
    }
}
    useEffect(()=>{
load(service)
    },[])
    if(loading){
        return <h1>Loading..</h1>
    }
    else if(error){
        return <h1>Cannot get donaters</h1>
    }
    return(
        <>
        {doadores.map((doador)=>
        <div key={doador.id}>
            <p>{doador.nome}</p>
        </div>
        )}
        </>
    )
}

export default Index