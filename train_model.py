#!/usr/bin/env python3
"""
Traffic Sign Classification Model Training Script
Uses your training data from: C:\Users\ASUS\OneDrive\Desktop\New folder (3)\Train
"""

import os
import numpy as np
import tensorflow as tf
from tensorflow.keras.models import Sequential
from tensorflow.keras.layers import Conv2D, MaxPooling2D, Dense, Flatten, Dropout, BatchNormalization
from tensorflow.keras.preprocessing.image import ImageDataGenerator
from tensorflow.keras.callbacks import EarlyStopping, ModelCheckpoint, ReduceLROnPlateau
import tensorflowjs as tfjs

# Configuration
TRAIN_DATA_PATH = r"C:\Users\ASUS\OneDrive\Desktop\New folder (3)\Train"
MODEL_SAVE_PATH = "./models/"
WEB_MODEL_PATH = "./web/models/"

# Model hyperparameters
IMG_HEIGHT = 64
IMG_WIDTH = 64
BATCH_SIZE = 32
EPOCHS = 50
LEARNING_RATE = 0.001

# Traffic sign classes (43 classes from German Traffic Sign Dataset)
CLASS_NAMES = [
    'Speed Limit 20', 'Speed Limit 30', 'Speed Limit 50', 'Speed Limit 60', 'Speed Limit 70',
    'Speed Limit 80', 'End Speed Limit 80', 'Speed Limit 100', 'Speed Limit 120', 'No Passing',
    'No Passing Trucks', 'Priority Road', 'Yield', 'Stop', 'No Vehicles', 'Vehicles > 3.5t Prohibited',
    'No Entry', 'General Caution', 'Left Curve', 'Right Curve', 'Double Curve', 'Bumpy Road',
    'Slippery Road', 'Narrow Road Right', 'Road Work', 'Traffic Signals', 'Pedestrians',
    'Children Crossing', 'Bicycles Crossing', 'Ice/Snow Warning', 'Wild Animals Crossing',
    'End All Speed/Passing Limits', 'Turn Right Ahead', 'Turn Left Ahead', 'Ahead Only',
    'Go Straight or Right', 'Go Straight or Left', 'Keep Right', 'Keep Left', 'Roundabout',
    'End No Passing', 'End No Passing Trucks'
]

def create_model(num_classes):
    """Create CNN model architecture optimized for traffic sign classification"""
    model = Sequential([
        # First Convolutional Block
        Conv2D(32, (3, 3), activation='relu', input_shape=(IMG_HEIGHT, IMG_WIDTH, 3)),
        BatchNormalization(),
        Conv2D(32, (3, 3), activation='relu'),
        MaxPooling2D(pool_size=(2, 2)),
        Dropout(0.25),
        
        # Second Convolutional Block
        Conv2D(64, (3, 3), activation='relu'),
        BatchNormalization(),
        Conv2D(64, (3, 3), activation='relu'),
        MaxPooling2D(pool_size=(2, 2)),
        Dropout(0.25),
        
        # Third Convolutional Block
        Conv2D(128, (3, 3), activation='relu'),
        BatchNormalization(),
        Conv2D(128, (3, 3), activation='relu'),
        MaxPooling2D(pool_size=(2, 2)),
        Dropout(0.25),
        
        # Fully Connected Layers
        Flatten(),
        Dense(512, activation='relu'),
        BatchNormalization(),
        Dropout(0.5),
        Dense(256, activation='relu'),
        Dropout(0.5),
        Dense(num_classes, activation='softmax')
    ])
    
    return model

def setup_data_generators():
    """Setup data generators for training and validation"""
    
    # Training data augmentation (helps with overfitting and improves generalization)
    train_datagen = ImageDataGenerator(
        rescale=1./255,
        rotation_range=15,          # Rotate images slightly
        zoom_range=0.1,             # Zoom in/out slightly
        width_shift_range=0.1,      # Shift horizontally
        height_shift_range=0.1,     # Shift vertically
        brightness_range=[0.8, 1.2], # Adjust brightness
        shear_range=0.1,            # Shear transformation
        validation_split=0.2        # Use 20% for validation
    )
    
    # Validation data (no augmentation, just rescaling)
    validation_datagen = ImageDataGenerator(
        rescale=1./255,
        validation_split=0.2
    )
    
    # Create generators
    train_generator = train_datagen.flow_from_directory(
        TRAIN_DATA_PATH,
        target_size=(IMG_HEIGHT, IMG_WIDTH),
        batch_size=BATCH_SIZE,
        class_mode='categorical',
        subset='training',
        shuffle=True,
        seed=42
    )
    
    validation_generator = validation_datagen.flow_from_directory(
        TRAIN_DATA_PATH,
        target_size=(IMG_HEIGHT, IMG_WIDTH),
        batch_size=BATCH_SIZE,
        class_mode='categorical',
        subset='validation',
        shuffle=False,
        seed=42
    )
    
    return train_generator, validation_generator

def setup_callbacks():
    """Setup training callbacks"""
    
    # Create directories if they don't exist
    os.makedirs(MODEL_SAVE_PATH, exist_ok=True)
    os.makedirs(WEB_MODEL_PATH, exist_ok=True)
    
    callbacks = [
        # Save best model
        ModelCheckpoint(
            filepath=os.path.join(MODEL_SAVE_PATH, 'best_model.h5'),
            monitor='val_accuracy',
            save_best_only=True,
            save_weights_only=False,
            mode='max',
            verbose=1
        ),
        
        # Early stopping to prevent overfitting
        EarlyStopping(
            monitor='val_loss',
            patience=10,
            restore_best_weights=True,
            verbose=1
        ),
        
        # Reduce learning rate when stuck
        ReduceLROnPlateau(
            monitor='val_loss',
            factor=0.2,
            patience=5,
            min_lr=0.0001,
            verbose=1
        )
    ]
    
    return callbacks

def train_model():
    """Main training function"""
    
    print("=" * 60)
    print("TRAFFIC SIGN CLASSIFICATION MODEL TRAINING")
    print("=" * 60)
    print(f"Training data path: {TRAIN_DATA_PATH}")
    print(f"Image size: {IMG_WIDTH}x{IMG_HEIGHT}")
    print(f"Batch size: {BATCH_SIZE}")
    print(f"Number of classes: {len(CLASS_NAMES)}")
    print("=" * 60)
    
    # Verify training data path exists
    if not os.path.exists(TRAIN_DATA_PATH):
        raise FileNotFoundError(f"Training data path not found: {TRAIN_DATA_PATH}")
    
    # Setup data generators
    print("Setting up data generators...")
    train_generator, validation_generator = setup_data_generators()
    
    num_classes = len(train_generator.class_indices)
    print(f"Found {num_classes} classes in training data")
    print(f"Training samples: {train_generator.samples}")
    print(f"Validation samples: {validation_generator.samples}")
    
    # Create model
    print("\nCreating CNN model...")
    model = create_model(num_classes)
    
    # Compile model
    model.compile(
        optimizer=tf.keras.optimizers.Adam(learning_rate=LEARNING_RATE),
        loss='categorical_crossentropy',
        metrics=['accuracy']
    )
    
    # Print model summary
    print("\nModel Architecture:")
    model.summary()
    
    # Setup callbacks
    callbacks = setup_callbacks()
    
    # Train model
    print(f"\nStarting training for {EPOCHS} epochs...")
    history = model.fit(
        train_generator,
        steps_per_epoch=train_generator.samples // BATCH_SIZE,
        validation_data=validation_generator,
        validation_steps=validation_generator.samples // BATCH_SIZE,
        epochs=EPOCHS,
        callbacks=callbacks,
        verbose=1
    )
    
    # Evaluate final model
    print("\nEvaluating model...")
    final_loss, final_accuracy = model.evaluate(validation_generator, verbose=0)
    print(f"Final validation accuracy: {final_accuracy:.4f}")
    print(f"Final validation loss: {final_loss:.4f}")
    
    # Save final model
    final_model_path = os.path.join(MODEL_SAVE_PATH, 'traffic_sign_model.h5')
    model.save(final_model_path)
    print(f"Model saved to: {final_model_path}")
    
    # Convert model to TensorFlow.js format for web deployment
    print("\nConverting model to TensorFlow.js format...")
    try:
        tfjs.converters.save_keras_model(model, WEB_MODEL_PATH)
        print(f"Web model saved to: {WEB_MODEL_PATH}")
        
        # Save class names for web application
        import json
        class_names_path = os.path.join(WEB_MODEL_PATH, 'class_names.json')
        with open(class_names_path, 'w') as f:
            json.dump(CLASS_NAMES[:num_classes], f)
        print(f"Class names saved to: {class_names_path}")
        
    except Exception as e:
        print(f"Warning: Could not convert to TensorFlow.js format: {e}")
        print("Install tensorflowjs with: pip install tensorflowjs")
    
    print("\n" + "=" * 60)
    print("TRAINING COMPLETED SUCCESSFULLY!")
    print("=" * 60)
    print(f"Your trained model is ready to use in the web application.")
    print(f"Make sure to copy the files from {WEB_MODEL_PATH} to your web server.")
    
    return model, history

if __name__ == "__main__":
    try:
        # Check if TensorFlow can access GPU
        print("TensorFlow version:", tf.__version__)
        print("GPU Available:", tf.config.list_physical_devices('GPU'))
        
        # Train the model
        model, history = train_model()
        
    except Exception as e:
        print(f"Error during training: {e}")
        print("Please check your data path and ensure all dependencies are installed.")
        print("\nRequired packages:")
        print("pip install tensorflow")
        print("pip install tensorflowjs")
        print("pip install pillow")
        print("pip install numpy")