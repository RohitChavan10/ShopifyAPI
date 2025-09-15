import { useState } from 'react';

export default function Dashboard() {
  const [formData, setFormData] = useState<any>({
    name: '',
    price: '',
    image: null,
    description: '',
    category: '',
    subcategory: '',
  });

const handleSubmit = async (e: React.FormEvent) => {
  e.preventDefault();

  const formPayload = new FormData();
  formPayload.append('name', formData.name);
  formPayload.append('price', formData.price);
  formPayload.append('description', formData.description);
  formPayload.append('category', formData.category);
  formPayload.append('subcategory', formData.subcategory);

  if (formData.image instanceof File) {
    formPayload.append('image', formData.image); // file
  }

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  try {
    const response = await fetch('/products', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken || '',
      },
      body: formPayload, // send FormData
    });

    if (!response.ok) {
      throw new Error(`Error: ${response.status}`);
    }

    const result = await response.json();
    console.log('Success:', result);
  } catch (error) {
    console.error('Request failed:', error);
  }
};



  return (
    <form onSubmit={handleSubmit} className="flex flex-col gap-2 w-64 p-4">
      <input
        type="text"
        placeholder="Product Name"
        value={formData.name}
        onChange={(e) => setFormData({ ...formData, name: e.target.value })}
        className="border p-2"
      />
      <input
        type="number"
        placeholder="Price"
        value={formData.price}
        onChange={(e) => setFormData({ ...formData, price: e.target.value })}
        className="border p-2"
      />
 <input
  type="file"
  accept="image/*"
  onChange={(e) =>
    setFormData({ ...formData, image: e.target.files ? e.target.files[0] : null })
  }
/>

      <input
        type="text"
        placeholder="Category"
        value={formData.category}
        onChange={(e) => setFormData({ ...formData, category: e.target.value })}
        className="border p-2"
      />
      <input
        type="text"
        placeholder="Subcategory"
        value={formData.subcategory}
        onChange={(e) => setFormData({ ...formData, subcategory: e.target.value })}
        className="border p-2"
      />
      <textarea
        placeholder="Description"
        value={formData.description}
        onChange={(e) => setFormData({ ...formData, description: e.target.value })}
        className="border p-2"
      />
      <button type="submit" className="bg-blue-500 text-white p-2 rounded">
        Submit
      </button>
    </form>
  );
}
