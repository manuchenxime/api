import { useEffect, useState } from "react";
import DoadorService from "../services/DoadorService";

function Index(){
const service = DoadorService()
const [doadores, setDoadores] = useState([])
const [loading, setLoading] = useState(true)
const [error, setError] = useState(false)
const [mensagem, setMensagem] = useState("")

async function load() {
    try{
    const dados = await service.listar()
    setDoadores(dados)
    }catch(error){
        console.log("error:"+error)
        console.log("erro ao carregar doadores")
    }
    finally{
    if(loading){
     return(
        <h1>Carregando...</h1>
     )
    }
    }
}

useEffect(()=>{
load()
},[])
}
export default Index