import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { fetchFormData } from '../api/client';
import PublicationMediaFields from '../components/PublicationMediaFields';

const categories = ['Annonce', 'Actualité', 'Événement', 'Pédagogie', 'Règlement'];

export default function CreatePublication() {
  const [form, setForm] = useState({
    title: '',
    content: '',
    category: categories[0],
    image: '',
    document_pdf: '',
  });
  const [imageFile, setImageFile] = useState(null);
  const [documentFile, setDocumentFile] = useState(null);
  const [message, setMessage] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const navigate = useNavigate();

  async function handleSubmit(event) {
    event.preventDefault();
    setMessage('');
    setSubmitting(true);

    try {
      const formData = new FormData();
      formData.append('title', form.title);
      formData.append('content', form.content);
      formData.append('category', form.category);

      if (imageFile) {
        formData.append('image_file', imageFile);
      } else if (form.image) {
        formData.append('image', form.image);
      }

      if (documentFile) {
        formData.append('document_file', documentFile);
      } else if (form.document_pdf) {
        formData.append('document_pdf', form.document_pdf);
      }

      await fetchFormData('/api/publications', formData, { method: 'POST' });
      navigate('/publications');
    } catch (err) {
      setMessage(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 className="text-xl font-semibold text-slate-900">Créer une publication</h2>
        <p className="mt-1 text-sm text-slate-500">Publiez une annonce avec texte, image et documents importés depuis votre ordinateur.</p>

        {message && <div className="mt-6 rounded-2xl bg-red-50 p-4 text-sm text-red-700">{message}</div>}

        <form className="mt-6 space-y-5" onSubmit={handleSubmit}>
          <label className="block">
            <span className="text-sm font-medium text-slate-700">Titre</span>
            <input
              type="text"
              value={form.title}
              onChange={(e) => setForm({ ...form, title: e.target.value })}
              required
              className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none"
            />
          </label>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Catégorie</span>
            <select
              value={form.category}
              onChange={(e) => setForm({ ...form, category: e.target.value })}
              className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none"
            >
              {categories.map((category) => (
                <option key={category} value={category}>{category}</option>
              ))}
            </select>
          </label>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Contenu</span>
            <textarea
              value={form.content}
              onChange={(e) => setForm({ ...form, content: e.target.value })}
              rows={6}
              required
              className="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none"
            />
          </label>

          <PublicationMediaFields
            imageUrl={form.image}
            documentUrl={form.document_pdf}
            onImageUrlChange={(value) => setForm((prev) => ({ ...prev, image: value }))}
            onDocumentUrlChange={(value) => setForm((prev) => ({ ...prev, document_pdf: value }))}
            imageFile={imageFile}
            documentFile={documentFile}
            onImageFileChange={setImageFile}
            onDocumentFileChange={setDocumentFile}
          />

          <button
            type="submit"
            disabled={submitting}
            className="rounded-2xl bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark disabled:opacity-60"
          >
            {submitting ? 'Enregistrement...' : 'Enregistrer la publication'}
          </button>
        </form>
      </div>
    </div>
  );
}
