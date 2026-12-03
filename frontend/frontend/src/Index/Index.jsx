
import { useEffect, useState } from "react";
import DoadorService from "../services/DoadorService";

function Index() {

    const service = DoadorService();

    const [doadores, setDoadores] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(false);
    const [mensagem, setMensagem] = useState("");

    async function load() {
        try {
            const dados = await service.listar();
            setDoadores(dados);

        } catch (erro) {
            console.log(erro);
            setError(true);
            setMensagem("Erro ao carregar doadores.");

        } finally {
            setLoading(false);
        }
    }

    useEffect(() => {
        load();
    }, []);

    if (loading) {
        return <h1>Carregando...</h1>;
    }

    if (error) {
        return <h1>{mensagem}</h1>;
    }

    return (
        <div>
            <h1>Lista de Doadores</h1>

            {doadores.length === 0 ? (
                <p>Nenhum doador encontrado.</p>
            ) : (
                doadores.map((doador) => (
                    <div key={doador.id}>
                        <p>{doador.nome}</p>
                    </div>
                ))
            )}
        </div>
    );
}

export default Index;
