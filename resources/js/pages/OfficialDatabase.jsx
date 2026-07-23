import { useEffect, useState } from 'react';
import { fetchJson } from '../api/client';

export default function OfficialDatabase() {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [query, setQuery] = useState('');
const [title, setTitle] = useState('');
const [content, setContent] = useState('');
const [source, setSource] = useState('');
const [validationDate, setValidationDate] = useState('');
const [showForm, setShowForm] = useState(false);

const [image, setImage] = useState(null);


const [editingId, setEditingId] = useState(null);
const [page, setPage] = useState(1);
const [meta, setMeta] = useState(null);
async function loadInformations(){

    const payload = await fetchJson(
        `/api/official-information?search=${encodeURIComponent(query)}&page=${page}&per_page=12`
    );

    setItems(payload.data);
    setMeta(payload.meta);
    setLoading(false);

}


useEffect(() => {

    setLoading(true);

    loadInformations();

}, [query, page]);
    

async function saveInformation() {

    try{

        const formData = new FormData();

        formData.append("title",title);
        formData.append("content",content);
        formData.append("source",source);
        formData.append("validation_date",validationDate);

        if(image){

            formData.append("image",image);

        }

        const token = localStorage.getItem("pui_token");

        let url="/api/official-information";

        let method="POST";

        if(editingId){

            url=`/api/official-information/${editingId}`;

            formData.append("_method","PUT");
        }

        const response=await fetch(url,{

            method,

            headers:{
                Accept:"application/json",
                Authorization:`Bearer ${token}`
            },

            body:formData

        });

        const data=await response.json();

        if(!response.ok){

            throw new Error(data.message || "Erreur");

        }

        alert(editingId
            ? "Information modifiée."
            : "Information ajoutée.");

        resetForm();

        loadInformations();

    }catch(e){

        alert(e.message);

    }

}
function resetForm(){

  loadInformations();

}
function editInformation(item){

    setEditingId(item.id);

    setTitle(item.title);
    setContent(item.content);
    setSource(item.source);

    if(item.validation_date){

        setValidationDate(item.validation_date.substring(0,10));

    }

    setShowForm(true);

}
async function deleteInformation(id){

    if(!confirm("Voulez-vous supprimer cette information ?")){

        return;

    }

    try{

        await fetchJson(`/api/official-information/${id}`,{

            method:"DELETE"

        });

        alert("Information supprimée.");

      loadInformations();

    }catch(e){

        alert(e.message);

    }

}
  
  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 className="text-xl font-semibold text-slate-900">Base de données officielle</h2>
            <p className="mt-1 text-sm text-slate-500">Consultez les informations validées par les administrateurs.</p>
          </div>
          <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
 <button
    onClick={() => setShowForm(true)}
    className="rounded-xl bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
>
   

    <h2 className="text-xl font-semibold">

{editingId
? "Modifier une information officielle"
: "Ajouter une information officielle"}

</h2>
</button>
</div>

          <input
            type="search"
            value={query}
           onChange={(e)=>{

    setQuery(e.target.value);

    setPage(1);

}}
            placeholder="Rechercher une source officielle..."
            className="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-brand focus:outline-none"
          />
        </div>
      </div>
      {showForm && (

<div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">

<h2 className="text-xl font-semibold">

{editingId
? "Modifier une information officielle"
: "Ajouter une information officielle"}

</h2>

<div className="space-y-4">

<input
className="w-full border rounded p-3"
placeholder="Titre"
value={title}
onChange={(e)=>setTitle(e.target.value)}
/>

<textarea
className="w-full border rounded p-3"
placeholder="Contenu"
value={content}
onChange={(e)=>setContent(e.target.value)}
/>

<input
className="w-full border rounded p-3"
placeholder="Source"
value={source}
onChange={(e)=>setSource(e.target.value)}
/>

<input
type="date"
className="w-full border rounded p-3"
value={validationDate}
onChange={(e)=>setValidationDate(e.target.value)}
/>

<input
type="file"
accept="image/*"
className="w-full border rounded p-3"
onChange={(e)=>setImage(e.target.files[0])}
/>{image && (

    <img
        src={URL.createObjectURL(image)}
        alt="Aperçu"
        className="w-64 h-40 object-cover rounded-lg border"
    />

)}

<div className="flex gap-3">

<button
onClick={saveInformation}
className="bg-blue-600 text-white px-5 py-3 rounded"
>

{editingId
? "Modifier"
: "Ajouter"}

</button>

<button
onClick={()=>setShowForm(false)}
className="bg-gray-500 text-white px-5 py-3 rounded"
>

Annuler

</button>

</div>

</div>

</div>

)}

      {loading ? (
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Chargement...</div>
      ) : items.length === 0 ? (
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Aucune information officielle trouvée.</div>
      ) : (
        <div className="grid gap-4 lg:grid-cols-2">
          {items.map((item) => (
        
    <article
        key={item.id}
        className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
    >

        {item.image && (

            <img
                src={item.image}
                alt={item.title}
                className="w-full h-56 object-cover rounded-xl mb-4"
            />

        )}

        <h3 className="text-lg font-semibold text-slate-900">

            {item.title}

        </h3>
              <p className="mt-3 text-sm text-slate-600">{item.content.slice(0, 160)}...</p>
              <div className="mt-4 flex items-center justify-between text-sm text-slate-500">
                <span>Source: {item.source}</span>
                <span>{item.validation_date ? new Date(item.validation_date).toLocaleDateString() : 'Non validé'}</span>
              </div>
              <div className="mt-4 flex gap-2">

    <button
        onClick={() => editInformation(item)}
        className="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600"
    >
        Modifier
    </button>

    <button
        onClick={() => deleteInformation(item.id)}
        className="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
    >
        Supprimer
    </button>

</div>
            </article>
          ))}
        </div>
      )}
    </div>
  );
}
