import { useState } from 'react';

export default function PublicationMediaFields({
  imageUrl,
  documentUrl,
  onImageUrlChange,
  onDocumentUrlChange,
  imageFile,
  documentFile,
  onImageFileChange,
  onDocumentFileChange,
  existingImageUrl = '',
  existingDocumentUrl = '',
}) {
  const [imagePreview, setImagePreview] = useState(null);

  function handleImageFileChange(event) {
    const file = event.target.files?.[0] ?? null;
    onImageFileChange(file);
    onImageUrlChange('');

    if (imagePreview) {
      URL.revokeObjectURL(imagePreview);
    }

    setImagePreview(file ? URL.createObjectURL(file) : null);
  }

  function handleDocumentFileChange(event) {
    onDocumentFileChange(event.target.files?.[0] ?? null);
    onDocumentUrlChange('');
  }

  const previewSource = imagePreview || existingImageUrl;

  return (
    <div className="space-y-6 rounded-3xl border border-slate-200 bg-slate-50 p-5">
      <div>
        <h3 className="text-sm font-semibold text-slate-900">Image illustrée</h3>
        <p className="mt-1 text-xs text-slate-500">Importez une image (JPG, PNG, GIF, WebP — max. 5 Mo) ou collez un lien.</p>

        <div className="mt-4 grid gap-4 lg:grid-cols-2">
          <label className="block">
            <span className="text-sm font-medium text-slate-700">Importer une image</span>
            <input
              type="file"
              accept="image/jpeg,image/png,image/gif,image/webp"
              onChange={handleImageFileChange}
              className="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-brand file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-dark"
            />
            {imageFile && <p className="mt-2 text-xs text-slate-500">{imageFile.name}</p>}
          </label>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Ou lien image</span>
            <input
              type="url"
              value={imageUrl}
              onChange={(e) => {
                onImageUrlChange(e.target.value);
                onImageFileChange(null);
                if (imagePreview) {
                  URL.revokeObjectURL(imagePreview);
                  setImagePreview(null);
                }
              }}
              placeholder="https://..."
              disabled={Boolean(imageFile)}
              className="mt-2 w-full rounded-2xl border border-slate-200 bg-white p-3 text-sm focus:border-brand focus:outline-none disabled:bg-slate-100"
            />
          </label>
        </div>

        {previewSource && (
          <img
            src={previewSource}
            alt="Aperçu"
            className="mt-4 max-h-48 rounded-2xl border border-slate-200 object-cover"
          />
        )}
      </div>

      <div>
        <h3 className="text-sm font-semibold text-slate-900">Document joint</h3>
        <p className="mt-1 text-xs text-slate-500">Importez un PDF ou Word (max. 10 Mo) ou collez un lien de téléchargement.</p>

        <div className="mt-4 grid gap-4 lg:grid-cols-2">
          <label className="block">
            <span className="text-sm font-medium text-slate-700">Importer un fichier</span>
            <input
              type="file"
              accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
              onChange={handleDocumentFileChange}
              className="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-brand file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-dark"
            />
            {documentFile && <p className="mt-2 text-xs text-slate-500">{documentFile.name}</p>}
          </label>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Ou lien document</span>
            <input
              type="url"
              value={documentUrl}
              onChange={(e) => {
                onDocumentUrlChange(e.target.value);
                onDocumentFileChange(null);
              }}
              placeholder="https://..."
              disabled={Boolean(documentFile)}
              className="mt-2 w-full rounded-2xl border border-slate-200 bg-white p-3 text-sm focus:border-brand focus:outline-none disabled:bg-slate-100"
            />
          </label>
        </div>

        {existingDocumentUrl && !documentFile && !documentUrl && (
          <p className="mt-3 text-xs text-slate-500">
            Document actuel :{' '}
            <a href={existingDocumentUrl} target="_blank" rel="noreferrer" className="text-brand underline">
              Télécharger
            </a>
          </p>
        )}
      </div>
    </div>
  );
}
