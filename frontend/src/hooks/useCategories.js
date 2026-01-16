import { useCategories } from '../hooks/useProducts';

const CategoryFilter = () => {
  const { categories, loading, error } = useCategories();

  if (loading) return <Loader />;
  if (error) return null;

  return (
    <div>
      {categories.map(category => (
        <button key={category.id}>
          {category.nom}
        </button>
      ))}
    </div>
  );
};