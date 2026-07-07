import pandas as pd
from sklearn.pipeline import Pipeline
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.ensemble import RandomForestRegressor
import joblib
import warnings

# Abaikan warning agar tampilan terminal bersih
warnings.filterwarnings('ignore')

print("1. Membaca dataset Skins_Price2_cleaned.csv...")
df = pd.read_csv('Skins_Price2_cleaned.csv')

# Preprocessing Data
price_columns = [
    'StatTrak Factory New', 'StatTrak Minimal Wear', 'StatTrak Field-Tested', 
    'StatTrak Well-Worn', 'StatTrak Battle-Scarred', 'Factory New', 
    'Minimal Wear', 'Field-Tested', 'Well-Worn', 'Battle-Scarred'
]
id_vars = ['Weapon', 'Name_Skins', 'Rarity', 'Min Wear', 'Max Wear', 'Case']

df_melted = df.melt(id_vars=id_vars, value_vars=price_columns, var_name='Condition', value_name='Price')
df_clean = df_melted[df_melted['Price'] > 0.0].copy()
df_clean['Is_StatTrak'] = df_clean['Condition'].apply(lambda x: 1 if 'StatTrak' in x else 0)
df_clean['Condition'] = df_clean['Condition'].str.replace('StatTrak ', '')
df_clean = df_clean.dropna(subset=['Weapon', 'Name_Skins', 'Rarity', 'Case', 'Price'])

X = df_clean.drop('Price', axis=1)
y = df_clean['Price']

print("2. Membangun model arsitektur...")
categorical_features = ['Weapon', 'Name_Skins', 'Rarity', 'Case', 'Condition']
numerical_features = ['Min Wear', 'Max Wear', 'Is_StatTrak']

preprocessor = ColumnTransformer(
    transformers=[
        ('num', StandardScaler(), numerical_features),
        ('cat', OneHotEncoder(handle_unknown='ignore'), categorical_features)
    ])

model_pipeline = Pipeline(steps=[
    ('preprocessor', preprocessor),
    ('regressor', RandomForestRegressor(n_estimators=100, random_state=42, n_jobs=-1))
])

print("3. Sedang melatih model... (Tunggu sebentar)")
# Kita latih menggunakan seluruh data untuk hasil terbaik di production
model_pipeline.fit(X, y) 

print("4. Menyimpan model ke .pkl...")
joblib.dump(model_pipeline, 'cs2_skin_price_predictor.pkl')

print("\n✅ BERHASIL! File cs2_skin_price_predictor.pkl BARU telah dibuat dengan versi Scikit-Learn yang cocok.")