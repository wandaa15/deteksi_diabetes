FROM python:3.11-slim

WORKDIR /app

COPY docker/ml/requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY docker/ml/app.py .

# model is volume-mounted at /app/model/rf_diabetes_model.pkl
RUN mkdir -p /app/model

EXPOSE 5000

CMD ["gunicorn", "--workers", "1", "--threads", "1", "--timeout", "120", "--bind", "0.0.0.0:5000", "app:app"]
