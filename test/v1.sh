#!/bin/bash

BASE=http://localhost:8000/api/v1
curl -s $BASE/commandes            > /tmp/v1_liste.json
curl -s $BASE/commandes/6          > /tmp/v1_une.json